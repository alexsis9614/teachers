const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const postcss = require('gulp-postcss');

function styles() {
    return gulp.src('assets/scss/*.scss')
        .pipe(sass({ outputStyle: 'expanded' }).on('error', sass.logError))
        .pipe(postcss()) // теперь PostCSS сам подхватывает Tailwind через конфиг
        .pipe(gulp.dest('assets/css'));
}

function watch() {
    gulp.watch('assets/scss/**/*.scss', styles);
}

exports.default = gulp.series(styles, watch);
