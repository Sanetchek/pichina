import gulp from 'gulp';
import {
  exec
} from 'child_process';
import plumber from 'gulp-plumber';
import cleanCSS from 'gulp-clean-css';
import concat from 'gulp-concat';
import uglify from 'gulp-uglify';
import postcss from 'gulp-postcss';
import autoprefixer from 'autoprefixer';
import fs from 'fs';
import path from 'path';

// Minify JavaScript
gulp.task('minify-js', function (done) {
  console.log('Starting minify-js task');
  return gulp.src('assets/js/scripts/*.js')
    .pipe(plumber())
    .pipe(concat('scripts.min.js'))
    .pipe(uglify().on('error', function (err) {
      console.error('Uglify error:', err.toString());
      this.emit('end');
    }))
    .pipe(gulp.dest('assets/js'))
    .on('end', function () {
      console.log('minify-js task completed');
      done();
    });
});

// Combine, minify, and autoprefix CSS, then output to style-rtl.css
gulp.task('minify-css', function () {
  console.log('Starting minify-css task');
  return gulp.src('assets/css/draft/*.css')
    .pipe(plumber())
    .pipe(concat('style.css'))
    .pipe(postcss([autoprefixer()]))
    .pipe(cleanCSS())
    .pipe(gulp.dest('.'));
});

// Compile RTL CSS after minifying CSS
gulp.task('compile-rtl', function (done) {
  console.log('Starting compile-rtl task');
  exec('npm run compile:rtl', (error, stdout, stderr) => {
    if (error) {
      console.error(`exec error: ${error}`);
      done(error);
      return;
    }
    console.log(`stdout: ${stdout}`);
    console.error(`stderr: ${stderr}`);
    done();
  });
});

// Task to minify and compile CSS
gulp.task('css', gulp.series('minify-css', 'compile-rtl'));

// Task to minify JavaScript
gulp.task('js', gulp.series('minify-js'));

// Watch task to run tasks on file changes
gulp.task('watch', function () {
  console.log('Watching files...');
  gulp.watch('assets/css/draft/*.css', gulp.series('css'));
  gulp.watch('assets/js/scripts/*.js', gulp.series('js'));
});

// Default task to run watch
gulp.task('default', gulp.series('watch'));

// Build task to run all tasks in sequence
gulp.task('build', gulp.series('css', 'js'));