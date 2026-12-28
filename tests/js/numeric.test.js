/**
 * Pastes the values from tests/data/numeric.json in the input of the `numeric` option type.
 * The php class must read them the same, see test_numeric_separators_and_rounding()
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
	let optionType;

	const input = {
		value: '',
		selectionStart: 0,
		selectionEnd: 0,
		setSelectionRange( start, end ) {
			this.selectionStart = start;
			this.selectionEnd = end;
		},
	};
	const attr = {
		'data-integer': false === option.integer ? '0' : '1',
		'data-negative': option.negative ? '1' : '0',
		'data-decimals': String( option.decimals || 0 ),
	};
	const $input = {
		get: () => input,
		val: () => input.value,
		attr: ( name ) => attr[ name ],
		addClass: () => $input,
		find: () => $input,
		on( events, callback ) {
			events.split( ' ' ).forEach( ( name ) => ( handlers[ name ] = callback ) );
			return $input;
		},
	};
	/** @return {boolean} If the browser must do its default action */
	const trigger = ( name, originalEvent ) => {
		let prevented = false;

		if ( handlers[ name ] ) {
			handlers[ name ].call( input, { originalEvent, preventDefault: () => ( prevented = true ) } );
		}

		return ! prevented;
	};
	const insert = ( text, data ) => {
		input.value = input.value.slice( 0, input.selectionStart ) + text + input.value.slice( input.selectionEnd );
		input.setSelectionRange( input.selectionStart + text.length, input.selectionStart + text.length );
		trigger( 'input', { data } );
	};

	vm.runInNewContext( script, {
		jQuery: () => $input,
		fw: { options: { register: ( name, type ) => ( optionType = type ) } },
		fwEvents: { on: ( name, callback ) => callback( { $elements: $input } ) },
		document: {
			activeElement: input,
			execCommand: ( command, showUi, text ) => {
				insert( text, text );
				return true;
			},
		},
	} );

	return {
		input,
		type: ( text ) => [ ...text ].forEach( ( character ) => insert( character, character ) ),
		paste( text ) {
			if ( trigger( 'paste', { clipboardData: { getData: () => text } } ) ) {
				insert( text, null );
			}
		},
		backspace() {
			input.value = input.value.slice( 0, -1 );
			input.setSelectionRange( input.value.length, input.value.length );
			trigger( 'input', { data: null } );
		},
		blur() {
			trigger( 'change' );
			trigger( 'blur' );
		},
		getValue: () => optionType.getValue( { el: input } ).value,
	};
}

for ( const [ text, option, expected ] of cases ) {
	test( `paste ${ text } ${ JSON.stringify( option ) }`, () => {
		const field = createInput( option );

		field.paste( text );
		assert.equal( field.getValue(), expected );
		field.blur();
		assert.equal( field.input.value === '' ? '' : Number( field.input.value.replace( /,/g, '' ) ), expected );
	} );
}

test( 'the decimals are rounded only after typing', () => {
	const field = createInput( { integer: false, decimals: 1 } );

	field.type( '1250,55' );
	assert.equal( field.input.value, '1,250.55' );
	field.blur();
	assert.equal( field.input.value, '1,250.6' );
} );

test( 'deleting a digit does not make the thousands separator a decimal point', () => {
	const field = createInput( { integer: false } );

	field.type( '1250' );
	assert.equal( field.input.value, '1,250' );
	field.backspace();
	assert.equal( field.input.value, '125' );
} );

test( 'dots typed as thousands separators in an integer', () => {
	const field = createInput( {} );

	field.type( '1.200.000' );
	assert.equal( field.input.value, '1,200,000' );
} );

test( 'other text around the pasted number', () => {
	const field = createInput( { integer: false } );

	field.paste( ' 1.250,5 đ\n' );
	assert.equal( field.input.value, '1,250.5' );
} );
