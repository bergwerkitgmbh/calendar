const { src, dest, parallel } = require('gulp');
const less = require('gulp-less');
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const dust = require('gulp-dust');


async function buildTemplates() {
    src('./source/templates/*.dust')
    .pipe(dust({ variable: 'data' }))
    .pipe(dest('./templates'));
};

async function buildCSS() {
    src([
        './source/less/agendav.less',
        './source/css/*.css',
        './source/print-css/*.css'
    ])
    .pipe(less())
    .pipe(cleanCSS())
    .pipe(dest('./css'));
};

async function buildJS() {
    src([
        './source/js/core/*.js',
        './source/js/other/*.js',
        './source/js/app/*.js',
        './source/templates/templates.js'
    ])
    .pipe(uglify())
    .pipe(dest('./js'));
};

async function copyImages() {
    src('./source/img/**/*')
    .pipe(dest('./img'));

    src('./source/artwork/**/*')
    .pipe(dest('./artwork'));
}

exports.default = parallel( buildTemplates, buildCSS, buildJS, copyImages );