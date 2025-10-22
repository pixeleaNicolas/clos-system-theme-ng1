'use strict';

// Console init
// --------------------------------------------------
//cd the-path
//npm install --save-dev gulp gulp-sass gulp-sourcemaps gulp-autoprefixer gulp-rename

// -----------------------------------------------------------------------------
// Dependencies
// -----------------------------------------------------------------------------
var gulp = require('gulp'),
    sass = require('gulp-sass'),
    sourcemaps = require('gulp-sourcemaps'),
    autoprefixer = require('gulp-autoprefixer'),
    rename = require('gulp-rename');

// -----------------------------------------------------------------------------
// Vars
// -----------------------------------------------------------------------------
var sassSrc = './scss/style.scss',
    sassSrcFolder = './scss/*.scss',
    sassSrcSubfolder = './scss/**/*.scss',
    sassDest = '../',
    sassOptions = {outputStyle: 'expanded', includePaths: 'scss/*.scss'},
    autoprefixerOptions = {browsers: ['last 2 versions', '> 5%', 'Firefox ESR']};

// -----------------------------------------------------------------------------
// Default tasks
// -----------------------------------------------------------------------------
// Sass compilation
// -------------------------
gulp.task('sass-build', function () {
    return gulp
        .src(sassSrc)        
        .pipe(sourcemaps.init())
        .pipe(sass(sassOptions).on('error', sass.logError))
        .pipe(autoprefixer(autoprefixerOptions))
        .pipe(sourcemaps.write())
        .pipe(rename('style.css'))
        .pipe(gulp.dest(sassDest))
        .resume();
});

// Watcher
// -------------------------
gulp.task('watch', function() {
    return gulp
        .watch([sassSrcFolder,sassSrcSubfolder], ['sass-build'])
        .on('change', function(event) {
          console.log('File ' + event.path + ' was ' + event.type + ', running tasks...');
        });
});

// -----------------------------------------------------------------------------
// Production tasks
// -----------------------------------------------------------------------------
gulp.task('css-compress', function () {
    return gulp
        .src(sassSrc)
        .pipe(sass({ outputStyle: 'compressed' }))
        .pipe(autoprefixer(autoprefixerOptions))
        .pipe(rename('style.css'))
        .pipe(gulp.dest(sassDest));
});

// -----------------------------------------------------------------------------
// Global tasks
// -----------------------------------------------------------------------------
gulp.task('prod', ['css-compress']);
gulp.task('default', ['sass-build', 'watch']);
