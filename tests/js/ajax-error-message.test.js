/**
 * The message for a failed ajax request must never be empty: HTTP/2 responses have no reason phrase,
 * so jQuery gives an empty `errorThrown`, e.g. when Wordfence blocks the save of the Theme Settings.
 *
 * Run: node --test tests/js/
 */
const test = require( 'node:test' );
const assert = require( 'node:assert' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const vm = require( 'node:vm' );

const script = fs.readFileSync( path.join( __dirname, '../../framework/static/js/fw.js' ), 'utf8' );
const source = script.match( /^fw\.getAjaxErrorMessage = [\s\S]*?^};/m )[ 0 ];

const context = {
	fw: {},
	_fw_localized: {
		l10n: {
			ajax_blocked_wordfence: 'wordfence',
			ajax_blocked: 'blocked',
			ajax_no_response: 'no response',
			ajax_error: 'error %d',
		},
	},
	/** Enough for the html below */
	DOMParser: class {
		parseFromString( html ) {
			const text = html.split( '<' ).map( ( part ) => part.slice( part.indexOf( '>' ) + 1 ) ).join( '' );

			return { body: { textContent: text } };
		}
	},
};
vm.runInNewContext( source, context );

const message = ( status, responseText, errorThrown ) =>
	context.fw.getAjaxErrorMessage( { status, responseText }, 'error', errorThrown );

test( 'request blocked by Wordfence', () => {
	const page = '<h1>403 Forbidden</h1><!-- WFWAF NONCE: abcdef1234 -->';

	assert.strictEqual( message( 403, page, '' ), 'wordfence' );
	assert.strictEqual( message( 403, page, 'Forbidden' ), 'wordfence' );
	assert.strictEqual( message( 503, page, '' ), 'wordfence' );
} );

test( 'request blocked by something else', () => {
	assert.strictEqual( message( 403, '<h1>403</h1>', '' ), 'blocked' );
	assert.strictEqual( message( 403, undefined, 'Forbidden' ), 'blocked' );
} );

test( 'no response', () => {
	assert.strictEqual( message( 0, undefined, '' ), 'no response' );
} );

test( 'PHP fatal error', () => {
	assert.strictEqual(
		message( 500, '\n<br />\n<b>Fatal error</b>: Uncaught Error: Oops in /var/www/a.php on line 1', '' ),
		'Fatal error: Uncaught Error: Oops'
	);
} );

test( '"Fatal error" outside of the visible text', () => {
	assert.strictEqual( message( 500, '<body>Oops<!-- Fatal error -->\n</body>', '' ), 'error 500' );
} );

test( 'other errors', () => {
	assert.strictEqual( message( 500, '', '' ), 'error 500' );
	assert.strictEqual( message( 502, '', undefined ), 'error 502' );
	assert.strictEqual( message( 500, '', 'Internal Server Error' ), 'Internal Server Error' );
	assert.strictEqual( message( 200, '<p>', new SyntaxError( 'Unexpected token' ) ), 'SyntaxError: Unexpected token' );
} );
