/**
 * "Save" button in the Page Builder header: saves the post without reloading the page
 */
( function ( $, fwe, data ) {
	/**
	 * @type {Object} builder
	 * @type {Function} save Must return a promise. On error, reject it with an optional message.
	 */
	var builder,
		save,
		isSaving = false,
		changedWhileSaving = false,
		savedValue, // of the builder, the last one known to be in database
		$button = $( '<button type="button" class="button button-primary fw-page-builder-ajax-save"></button>' ).text( data.l10n.save ),
		$status = $( '<span class="fw-page-builder-ajax-save-status" role="status"></span>' );

	function setStatus( type, text ) {
		$status.attr( 'data-status', type ).text( text );
	}

	/**
	 * Do what is done on the form submit, because this event is not triggered here:
	 * write the last changes in inputs and render the options from the tabs that were not opened yet.
	 */
	function prepareForm( $form ) {
		if ( window.tinyMCE ) {
			window.tinyMCE.triggerSave();
		}

		$form.triggerHandler( 'submit.fw-tabs' );
		$form.triggerHandler( 'submit.fw-builder-input' );
	}

	/** Classic editor: send the same form as the "Update" button */
	var classic = {
		$form: null,
		lastSavedString: null,
		init: function () {
			var originalAutosave = window.autosave;

			/**
			 * Nothing to autosave if there are no changes since the last ajax save.
			 * WordPress skips the autosave when this function returns false.
			 */
			window.autosave = function () {
				if ( classic.lastSavedString !== null && classic.lastSavedString === wp.autosave.getCompareString() ) {
					return false;
				}

				return originalAutosave ? originalAutosave.apply( this, arguments ) : true;
			};
		},
		getFormData: function () {
			var formData = new FormData( this.$form[0] );

			formData.set( 'action', 'editpost' );
			formData.set( 'save', '1' ); // the same as "Save Draft" or "Update", it doesn't publish drafts
			formData.set( 'wp-preview', '' );
			formData.set( data.requestKey, '1' );

			// The new custom field would be added again on every save. It has its own "Add" button.
			_.each( [ 'metakeyselect', 'metakeyinput', 'metavalue' ], function ( name ) {
				formData.delete( name );
			} );

			return this.compress( formData );
		},
		/** Same as on the form submit, prevents the post_max_size error */
		compress: function ( formData ) {
			var value = builder.$input.val();

			if ( ! window.JSZip || ! builder.$input.closest( '[data-compression]' ).length || value.length < 200000 ) {
				return Promise.resolve( formData );
			}

			var zip = new JSZip();

			zip.file( 'builder.json', value );

			return zip.generateAsync( {type: 'base64', compression: 'DEFLATE'} ).then( function ( content ) {
				formData.set( builder.$input.attr( 'name' ), content );

				return formData;
			} );
		},
		save: function () {
			var compareString, value;

			prepareForm( classic.$form );
			value = builder.$input.val();

			if ( wp.autosave ) {
				wp.autosave.server.tempBlockSave();
				compareString = wp.autosave.getCompareString();
			}

			return classic.getFormData().then( function ( formData ) {
				return window.fetch( classic.$form.attr( 'action' ), { // .action is the input with this name
					method: 'POST',
					body: formData,
					credentials: 'same-origin'
				} );
			} ).then( function ( response ) {
				// it's html if WordPress refused the request or asks to log in
				return response.json();
			} ).then( function ( response ) {
				if ( ! response.success ) {
					return Promise.reject( response.data && response.data.message );
				}

				savedValue = value;
				classic.onSaved( response.data, compareString );
			} );
		},
		onSaved: function ( post, compareString ) {
			var $originalStatus = $( '#original_post_status' ),
				oldStatus = $originalStatus.val();

			if ( oldStatus === 'auto-draft' ) {
				// The post exists now. Without this, the page reload would create another one.
				window.history.replaceState( null, '', post.edit_url );
				$( '#auto_draft' ).val( '' );
				oldStatus = 'draft';
				$originalStatus.val( oldStatus );
			}

			if ( ! wp.autosave ) {
				return;
			}

			this.lastSavedString = compareString;

			if ( compareString === wp.autosave.getCompareString() ) {
				this.forgetUnsavedChanges();
			}

			if ( post.status !== oldStatus && ! changedWhileSaving ) {
				// The status was changed in the "Publish" box, whose html depends on it
				$( window ).off( 'beforeunload.edit-post' );
				window.location.href = post.edit_url;
			}
		},
		/**
		 * Prevent the "The changes you made will be lost" and "The backup of this post in your browser is different" messages
		 */
		forgetUnsavedChanges: function () {
			var key = 'wp-autosave-' + ( window.autosaveL10n && window.autosaveL10n.blog_id ),
				backups;

			wp.autosave.local.save(); // remember the current values, to not save them again

			try {
				backups = JSON.parse( window.sessionStorage.getItem( key ) );

				if ( backups ) {
					delete backups[ 'post_' + $( '#post_ID' ).val() ];
					window.sessionStorage.setItem( key, JSON.stringify( backups ) );
				}
			} catch ( e ) {}

			// There is no public method to update the values with which autosave.js compares the current ones
			$( document ).trigger( 'tinymce-editor-init.autosave', [ {id: 'content', save: function () {}} ] );
		}
	};

	/** Block editor: it already saves with ajax the post, then the meta boxes */
	var blockEditor = {
		metaBoxesFailed: false,
		init: function () {
			// The block editor doesn't tell if the meta boxes were not saved
			wp.apiFetch.use( function ( options, next ) {
				var value = builder.$input.val(),
					result = next( options );

				if ( options.url && options.url === window._wpMetaBoxUrl ) {
					result.then( function () {
						savedValue = value;
						wp.data.dispatch( 'core/notices' ).removeNotice( data.requestKey );
					}, function () {
						blockEditor.metaBoxesFailed = true;
						wp.data.dispatch( 'core/notices' ).createErrorNotice( data.l10n.metaBoxesError, {id: data.requestKey} );
					} );
				}

				return result;
			} );
		},
		save: function () {
			var editor = wp.data.select( 'core/editor' );

			$( '.metabox-location-normal, .metabox-location-advanced, .metabox-location-side' ).each( function () {
				prepareForm( $( this ) );
			} );

			if ( ! editor.isEditedPostSaveable() ) {
				return Promise.reject( editor.isSavingPost() ? '' : data.l10n.empty );
			}

			blockEditor.metaBoxesFailed = false;

			return Promise.resolve( wp.data.dispatch( 'core/editor' ).savePost() )
				.then( blockEditor.waitMetaBoxes )
				.then( function () {
					if ( editor.didPostSaveRequestFail() ) {
						return Promise.reject();
					}

					if ( blockEditor.metaBoxesFailed ) {
						return Promise.reject( data.l10n.metaBoxesError );
					}
				} );
		},
		/** Before WordPress 6.7 the meta boxes are saved after the savePost() promise is resolved */
		waitMetaBoxes: function () {
			return new Promise( function ( resolve ) {
				setTimeout( function check() {
					if ( wp.data.select( 'core/edit-post' ).isSavingMetaBoxes() ) {
						setTimeout( check, 100 );
					} else {
						resolve();
					}
				}, 0 );
			} );
		}
	};

	function onClick() {
		if ( isSaving ) {
			return;
		}

		isSaving = true;
		$button.attr( 'aria-disabled', 'true' ).addClass( 'disabled' );
		setStatus( 'saving', data.l10n.saving );

		var promise;

		try {
			promise = save();
		} catch ( e ) {
			promise = Promise.reject( e );
		}

		// the changes made until now are in the request
		changedWhileSaving = false;

		promise.then( function () {
			setStatus( 'saved', changedWhileSaving ? '' : data.l10n.saved );
			fwe.trigger( 'fw:ext:page-builder:ajax-save:saved' );
		}, function ( error ) {
			setStatus( 'error', typeof error === 'string' && error ? error : data.l10n.error );
		} ).then( function () {
			isSaving = false;
			$button.removeAttr( 'aria-disabled' ).removeClass( 'disabled' );
		} );
	}

	$( document.body ).on( 'fw:option-type:builder:init.fw-page-builder-ajax-save', function ( e, eventData ) {
		if ( eventData.builder.get( 'type' ) !== 'page-builder' || eventData.$option.attr( 'id' ) !== data.optionId ) {
			return;
		}

		$( document.body ).off( '.fw-page-builder-ajax-save' );

		builder = eventData.builder;
		classic.$form = eventData.$option.closest( 'form#post' );

		if ( $( '#editor.block-editor__container' ).length ) {
			blockEditor.init();
			save = blockEditor.save;
		} else if ( classic.$form.length ) {
			classic.init();
			save = classic.save;
		} else {
			return;
		}

		builder.$input.on( 'fw-builder:input:change', function () {
			changedWhileSaving = true;

			if ( $status.attr( 'data-status' ) === 'saved' ) {
				setStatus( '', '' );
			}
		} );

		savedValue = builder.$input.val();

		// WordPress warns only about its own fields. With this namespace, it removes the warning on the form submit.
		$( window ).on( 'beforeunload.edit-post', function ( event ) {
			if ( builder.$input.val() !== savedValue ) {
				event.preventDefault();

				return data.l10n.unsaved;
			}
		} );

		$button.on( 'click', onClick );

		eventData.$headerTools
			.removeClass( 'fw-hidden' )
			.append( $( '<div class="fw-page-builder-ajax-save-wrapper"></div>' ).append( $status, $button ) );
	} );
} )( jQuery, fwEvents, _fw_page_builder_ajax_save );
