/**
 * Types and pastes the values from tests/data/numeric.json in the input of the `numeric` option type.
 * The comma is only for thousands. The other formats are for values already saved, so the input must refuse them.
 * The php class must read the others the same, see test_numeric_separators_and_rounding()
 *
 * Run: node --test tests/js/
 */
const test = require( 'node:test' );
const assert = require( 'node:assert' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const vm = require( 'node:vm' );

const root = path.join( __dirname, '../..' );
const script = fs.readFileSync( path.join( root, 'framework/includes/option-types/numeric/static/js/scripts.js' ), 'utf8' );
const cases = JSON.parse( fs.readFileSync( path.join( root, 'tests/data/numeric.json' ), 'utf8' ) );

/** Only what the script uses from jQuery and from the browser */
function createInput( option ) {
	const handlers = {};
	const data = {};
	let optionType;

	const input = {
		value: '',
		selectionStart: 0,
		selectionEnd: 0,
		error: '',
		reported: 0,
		setCustomValidity( message ) {
			this.error = message;
		},
		reportValidity() {
			this.reported++;
		},
		setSelectionRange( start, end ) {
			this.selectionStart = start;
			this.selectionEnd = end;
		},
	};
	const attr = {
		'data-integer': false === option.integer ? '0' : '1',
		'data-negative': option.negative ? '1' : '0',
		'data-error': 'Not a number',
		'data-decimals': String( option.decimals || 0 ),
	};
	const $input = {
		data( name, value ) {
			if ( undefined === value ) {
				return data[ name ];
			}
			data[ name ] = value;
		},
		val: () => input.value,
		attr: ( name ) => attr[ name ],
		addClass: () => $input,
		find: () => $input,
		on( events, callback ) {
			events.split( ' ' ).forEach( ( name ) => ( handlers[ name ] = [ ...( handlers[ name ] || [] ), callback ] ) );
			return $input;
		},
	};
	const trigger = ( name, originalEvent ) =>
		( handlers[ name ] || [] ).forEach( ( callback ) => callback.call( input, { type: name, originalEvent, ...originalEvent } ) );
	const insert = ( text, isComposing = false ) => {
		trigger( 'beforeinput', { isComposing } );
		input.value = input.value.slice( 0, input.selectionStart ) + text + input.value.slice( input.selectionEnd );
		input.setSelectionRange( input.selectionStart + text.length, input.selectionStart + text.length );
		trigger( 'input', { isComposing } );
	};

	vm.runInNewContext( script, {
		jQuery: () => $input,
		fw: { options: { register: ( name, type ) => ( optionType = type ) } },
		fwEvents: { on: ( name, callback ) => callback( { $elements: $input } ) },
	} );

	return {
		input,
		type( text ) {
			[ ...text ].forEach( ( character ) => {
				trigger( 'keydown', { key: character } );
				insert( character );
			} );
		},
		paste: ( text ) => insert( text ),
		compose( text ) {
			trigger( 'compositionstart', {} );
			insert( text, true );
			trigger( 'compositionend', {} );
		},
		backspace() {
			trigger( 'beforeinput', {} );
			input.value = input.value.slice( 0, -1 );
			input.setSelectionRange( input.value.length, input.value.length );
			trigger( 'input', { inputType: 'deleteContentBackward' } );
		},
		deleteFirst() {
			input.setSelectionRange( 0, 0 );
			trigger( 'beforeinput', {} );
			input.value = input.value.slice( 1 );
			input.setSelectionRange( 0, 0 );
			trigger( 'input', { inputType: 'deleteContentForward' } );
		},
		undo( value ) {
			trigger( 'beforeinput', {} );
			input.value = value;
			input.setSelectionRange( value.length, value.length );
			trigger( 'input', { inputType: 'historyUndo' } );
		},
		triggerInput: () => trigger( 'input', {} ),
		blur() {
			trigger( 'change' );
			trigger( 'blur' );
		},
		getValue: () => optionType.getValue( { el: input } ).value,
	};
}

const isStandard = ( text, option ) =>
	( false === option.integer ? /^-?(\d*|[1-9]\d{0,2}(,\d{3})+)(\.\d+)?$/ : /^-?(\d*|[1-9]\d{0,2}(,\d{3})+)$/ ).test( text )
	&& ( option.negative || ! text.startsWith( '-' ) );
const toNumber = ( text ) => text === '' ? '' : Number( text.replace( /,/g, '' ) );

for ( const [ text, option, expected ] of cases ) {
	if ( isStandard( text, option ) ) {
		for ( const action of [ 'type', 'paste' ] ) {
			test( `${ action } ${ text } ${ JSON.stringify( option ) }`, () => {
				const field = createInput( option );

				field[ action ]( text );
				// the commas are added automatically, so a typed one is only explained
				assert.equal( field.input.reported, 'type' === action ? text.split( ',' ).length - 1 : 0 );
				assert.equal( field.getValue(), expected );
				field.blur();
				assert.equal( toNumber( field.input.value ), expected );
			} );
		}
	} else {
		test( `refuse the pasted ${ text } ${ JSON.stringify( option ) }`, () => {
			const field = createInput( option );

			field.type( '12' );
			field.input.setSelectionRange( 0, 2 );
			field.paste( text );
			assert.equal( field.input.value, '12' );
			assert.deepEqual( [ field.input.selectionStart, field.input.selectionEnd ], [ 0, 2 ] );
			assert.equal( field.input.error, 'Not a number' );
			assert.equal( field.input.reported, 1 );
			field.blur();
			assert.equal( field.input.error, '' );
		} );
	}
}

test( 'the decimals are rounded only after typing', () => {
	const field = createInput( { integer: false, decimals: 1 } );

	field.type( '1250.55' );
	assert.equal( field.input.value, '1,250.55' );
	field.blur();
	assert.equal( field.input.value, '1,250.6' );
} );

test( 'a typed comma or second point is refused and explained', () => {
	const field = createInput( { integer: false } );

	field.type( '1246,' );
	assert.equal( field.input.value, '1,246' );
	assert.equal( field.input.reported, 1 );
	field.type( '.98' );
	assert.equal( field.input.value, '1,246.98' );
	field.type( '.' );
	assert.equal( field.input.value, '1,246.98' );
	assert.equal( field.input.reported, 2 );
} );

test( 'the caret stays before the same digit', () => {
	const field = createInput( { integer: false } );
	const caret = () => field.input.value.slice( 0, field.input.selectionStart ) + '|' + field.input.value.slice( field.input.selectionStart );

	field.type( '1250.5' );
	field.input.setSelectionRange( 3, 3 );
	field.type( '9' );
	assert.equal( caret(), '12,9|50.5' );
	field.type( '7' );
	assert.equal( caret(), '129,7|50.5' );
	field.type( ',' );
	assert.equal( caret(), '129,7|50.5' );
	field.paste( '1,000' );
	assert.equal( caret(), '1,297,100,0|50.5' );
	assert.equal( field.getValue(), 1297100050.5 );
} );

test( 'deleting a digit moves the thousands separators', () => {
	const field = createInput( { integer: false } );

	field.type( '1250' );
	assert.equal( field.input.value, '1,250' );
	field.backspace();
	assert.equal( field.input.value, '125' );
	assert.equal( field.input.reported, 0 );
} );

test( 'the separator that remains after deleting the first digit is not a typed comma', () => {
	const field = createInput( { integer: false } );

	field.type( '1234567.5' );
	field.deleteFirst();
	assert.equal( field.input.value, '234,567.5' );
	assert.equal( field.input.selectionStart, 0 );
	assert.equal( field.input.reported, 0 );
} );

test( 'undo can bring back the separators', () => {
	const field = createInput( {} );

	field.type( '12' );
	field.undo( '12,345' );
	assert.equal( field.input.value, '12,345' );
	assert.equal( field.input.reported, 0 );
} );

test( 'refuse the wrong text that the browser can make at redo', () => {
	const field = createInput( {} );

	field.type( '1234' );
	field.undo( '1,23412341234' );
	assert.equal( field.input.value, '1,234' );
	assert.equal( field.input.reported, 1 );
} );

test( 'a second "input" event after the text was composed', () => {
	const field = createInput( {} );

	field.type( '123' );
	field.input.setSelectionRange( 1, 1 );
	field.compose( '4' );
	field.triggerInput();
	assert.equal( field.input.value, '1,423' );
	assert.equal( field.input.reported, 0 );
	field.compose( 'ă' );
	field.triggerInput();
	assert.equal( field.input.value, '1,423' );
	assert.equal( field.input.error, 'Not a number' );
} );

test( 'the message is hidden after a correct paste', () => {
	const field = createInput( { integer: false } );

	field.paste( '1,5' );
	assert.equal( field.input.error, 'Not a number' );
	field.paste( '1,250.5' );
	assert.equal( field.input.error, '' );
	assert.equal( field.getValue(), 1250.5 );
} );

test( 'spaces around the pasted number', () => {
	const field = createInput( { integer: false } );

	field.paste( ' 1,246.98\t' );
	assert.equal( field.input.value, '1,246.98' );
	assert.equal( field.input.selectionStart, 8 );
	assert.equal( field.input.reported, 0 );
} );

test( 'letters composed by an IME are refused after they are composed', () => {
	const field = createInput( {} );

	field.type( '12' );
	field.compose( 'ă' );
	assert.equal( field.input.value, '12' );
	assert.equal( field.input.reported, 1 );
} );
