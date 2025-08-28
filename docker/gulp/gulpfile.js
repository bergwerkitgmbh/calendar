
const { src, dest, series } = require('gulp');
const less = require('gulp-less');
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const dust = require('gulp-dust');



// Build tasks
async function buildTemplates() {
    await src('/app/assets/templates/*.dust')
    .pipe(dust({ variable: 'data' }))
    .pipe(dest('/app/assets/output/templates.js'));
};

async function buildCSS() {
    await src(['/app/assets/less/agendav.less', '/app/assets/css/*.css', '/app/assets/print-css/*.css'])
    .pipe(less())
    .pipe(cleanCSS())
    .pipe(dest('/app/assets/output/css'));
};

async function buildJS() {
    await src(['/app/assets/js/core/*.js', '/app/assets/js/other/*.js', '/app/assets/js/app/*.js', '/app/assets/templates/templates.js'])
    .pipe(uglify())
    .pipe(dest('/app/assets/output/js'));
};

exports.default = series( buildTemplates, buildCSS, buildJS);