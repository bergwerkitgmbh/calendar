FROM node:14-alpine

# set workdir
WORKDIR /agendav

# install gulp globally
RUN npm install --global gulp-cli

# copy package.json and install packages
COPY package.json .
RUN npm install --save-dev

# install local gulp and its extensions
RUN npm install gulp &&\
    npm install gulp-less &&\
    npm install gulp-clean-css &&\
    npm install gulp-uglify &&\
    npm install gulp-dust
