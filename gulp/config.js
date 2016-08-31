'use strict';

var conf = require('json-config-reader').read('package.json');

conf.src = './';
conf.dist = './';
conf.bower = './bower_components';
conf.icons = './icons';
conf.build = './tmp';

module.exports = conf;