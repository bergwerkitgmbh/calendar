
const { src, dest } = require('gulp');
const less = require('gulp-less');

exports.default = function() {
    return Promise.resolve( src('/app/assets/styles/less/*.less')
    .pipe(less())
    .pipe(dest('/app/assets/styles/css/app.css')));
}
  
