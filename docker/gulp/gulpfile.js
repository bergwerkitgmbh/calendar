const { src, dest, parallel } = require('gulp');
const less = require('gulp-less');
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const dust = require('gulp-dust');


async function buildTemplates() {
    src('./assets/source/templates/*.dust')
    .pipe(dust({ variable: 'data' }))
    .pipe(dest('./assets/templates'));
};

async function buildCSS() {
    src([
        './assets/source/less/agendav.less',
        './assets/source/css/*.css',
        './assets/source/print-css/*.css'
    ])
    .pipe(less())
    .pipe(cleanCSS())
    .pipe(dest('./assets/css'));
};

async function buildJS() {
    src([
        './assets/source/js/core/*.js',
        './assets/source/js/other/*.js',
        './assets/source/js/app/*.js',
        './assets/source/templates/templates.js'
    ])
    .pipe(uglify())
    .pipe(dest('./assets/js'));
};

async function copyImages() {
    src('./assets/source/img/**/*')
    .pipe(dest('./assets/img'));

    src('./assets/source/artwork/**/*')
    .pipe(dest('./assets/artwork'));
}

exports.default = parallel( buildTemplates, buildCSS, buildJS, copyImages );