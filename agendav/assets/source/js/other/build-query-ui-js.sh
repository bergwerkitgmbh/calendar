#!/bin/bash

# This command concatenates multiple JavaScript files from the jQuery UI library into a single file named jquery-ui.js
cat ../../../node_modules/jquery-ui/ui/{core,position,widget,widgets/autocomplete,widgets/button,widgets/datepicker,widgets/dialog,widgets/menu}.js > jquery-ui.js
