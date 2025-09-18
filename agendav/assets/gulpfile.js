const { src, dest, parallel } = require('gulp');
const less = require('gulp-less');
const cleanCSS = require('gulp-clean-css');
const stripComments = require('gulp-strip-comments');
const concat = require('gulp-concat');
const uglify = require('gulp-uglify');
const dust = require('gulp-dust');


async function buildTemplates() {
    src('./source/templates/*.dust')
    .pipe(dust({ variable: 'data' }))
    .pipe(dest('./compiled/templates'));
};

async function buildCSS() {
    src([
        './source/less/agendav.less',
        './source/css/*.css',
    ])
    .pipe(stripComments.text())
    .pipe(less())
    .pipe(cleanCSS())
    .pipe(concat('agendav.css'))
    .pipe(dest('./compiled/css'));
};

async function buildPrintCSS() {
    src('./source/print-css/*.css')
    .pipe(stripComments.text())
    .pipe(concat('agendav_print.css'))
    .pipe(cleanCSS())
    .pipe(dest('./compiled/css'));
};

async function buildJS() {
    src([
        './source/js/core/*.js',
        './source/js/other/*.js',
        './source/js/app/*.js',
        './source/templates/templates.js'
    ])
    .pipe(stripComments())
    .pipe(concat('agendav.js'))
    .pipe(uglify())
    .pipe(dest('./compiled/js'));
};

exports.default = parallel( buildTemplates, buildCSS, buildPrintCSS, buildJS );