const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	// gulp dist の出力先.
	{ ignores: [ 'low-key-toolbar/**' ] },
	...defaultConfig,
	{
		settings: {
			// WordPress 本体が提供するため、インストールせずに使うパッケージ.
			'import/core-modules': [
				'@wordpress/api-fetch',
				'@wordpress/components',
				'@wordpress/data',
				'@wordpress/editor',
				'@wordpress/element',
				'@wordpress/i18n',
				'@wordpress/plugins',
			],
		},
	},
];
