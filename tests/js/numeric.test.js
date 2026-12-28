/**
 * Types and pastes the values from tests/data/numeric.json in the input of the `numeric` option type.
 * The ones with separators are only for values already saved, so the input must refuse them.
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
		( handlers[ name ] || [] ).forEach( ( callback ) => callback.call( input, { originalEvent } ) );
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
				trigger( 'keydown' );
				insert( character );
			} );
		},
		paste: ( text ) => insert( text ),
		compose( text ) {
			trigger( 'compositionstart', {} );
			insert( text, true );
			trigger( 'compositionend', {} );
		},
		blur() {
			trigger( 'change' );
			trigger( 'blur' );
		},
		getValue: () => optionType.getValue( { el: input } ).value,
	};
}

const isStandard = ( text, option ) =>
	( false === option.integer ? /^-?\d*(\.\d+)?$/ : /^-?\d*$/ ).test( text ) && ( option.negative || ! text.startsWith( '-' ) );

for ( const [ text, option, expected ] of cases ) {
	if ( isStandard( text, option ) ) {
		for ( const action of [ 'type', 'paste' ] ) {
			test( `${ action } ${ text } ${ JSON.stringify( option ) }`, () => {
				const field = createInput( option );

				field[ action ]( text );
				assert.equal( field.input.reported, 0 );
				assert.equal( field.getValue(), expected );
				field.blur();
				assert.equal( field.input.value === '' ? '' : Number( field.input.value ), expected );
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
	assert.equal( field.input.value, '1250.55' );
	field.blur();
	assert.equal( field.input.value, '1250.6' );
} );

test( 'a typed comma or second point is refused and explained', () => {
	const field = createInput( { integer: false } );

	field.type( '1246,' );
	assert.equal( field.input.value, '1246' );
	assert.equal( field.input.reported, 1 );
	field.type( '.98' );
	assert.equal( field.input.value, '1246.98' );
	assert.equal( field.input.error, '' );
	field.type( '.' );
	assert.equal( field.input.value, '1246.98' );
	assert.equal( field.input.reported, 2 );
} );

test( 'unfinished numbers are completed after typing', () => {
	for ( const [ text, expected ] of [ [ '.5', '0.5' ], [ '-.5', '-0.5' ], [ '5.', '5' ], [ '007', '7' ], [ '-', '' ], [ '.', '' ], [ '0', '0' ], [ '0.50', '0.50' ] ] ) {
		const field = createInput( { integer: false, negative: true } );

		field.type( text );
		assert.equal( field.input.value, text );
		field.blur();
		assert.equal( field.input.value, expected );
	}
} );

test( 'spaces around the pasted number', () => {
	const field = createInput( { integer: false } );

	field.paste( ' 1246.98\t' );
	assert.equal( field.input.value, '1246.98' );
	assert.equal( field.input.reported, 0 );
} );

test( 'letters composed by an IME are refused after they are composed', () => {
	const field = createInput( {} );

	field.type( '12' );
	field.compose( 'ă' );
	assert.equal( field.input.value, '12' );
	assert.equal( field.input.reported, 1 );
} );
