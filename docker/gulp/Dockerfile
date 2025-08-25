FROM node:14-alpine

WORKDIR /app

# musl-dev is required for the node-sass binary from https://github.com/sass/node-sass/issues/1589
RUN npm install --global gulp-cli
RUN npm install gulp-less
RUN npm init -y
RUN npm install gulp