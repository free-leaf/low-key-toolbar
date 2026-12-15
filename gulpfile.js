const { rm } = require( 'node:fs/promises' );
const gulp = require( 'gulp' );

const distName = 'low-key-toolbar';

// 前回の出力を削除
gulp.task( 'clean', () => rm( distName, { recursive: true, force: true } ) );

// 配布用ファイル書き出し
gulp.task( 'copy', () =>
	gulp
		.src(
			[
				'*.php',
				'*.txt',
				'admin/**',
				'build/**',
				'includes/**',
				'languages/**',
				'src/**',
			],
			{
				base: '.',
				// 指定しないと、.mo などのバイナリファイルが壊れる
				encoding: false,
			}
		)
		.pipe( gulp.dest( distName ) )
);

// 出力
gulp.task( 'dist', gulp.series( 'clean', 'copy' ) );
