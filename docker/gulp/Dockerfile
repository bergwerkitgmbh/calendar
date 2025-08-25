FROM node:14-alpine

# set workdir
WORKDIR /app

# start a placeholder project, asset files get mounted into it later
RUN npm install --global gulp-cli && \
    npm install gulp-less && \
    npm init -y && \
    npm install gulp