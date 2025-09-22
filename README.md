# AgenDAV - a CalDAV web client

## Project Setup:

#### 1) Run Containers:

Execute `docker compose up --build` in the projects main directory.

#### 2) Asset Compilation:

Compilation is intended to be done with a docker container.
Use this command to run it:

`docker compose up gulp --build`

If you don't have Docker at your disposal follow these steps:

1. Make sure you have `Node-js` installed. Version 14 was used in development.
2. Install Gulp globally: `npm install --global gulp-cli`
3. Run the `build_assets.sh` Script in `./agendav/assets`

#### 3) Database Migrations:

To ensure the application functions properly, the database migrations must be executed to prepare the database.
This is done by using Symfony's CLI. The following instructions assume you run the project in a docker environment.

1. Execute `docker compose exec agendav bash` to get shell access to the projects main container.

2. Change into the applications main directory inside the container. `cd var/www/html`

3. Run Symfony CLI with `./bin/console doctrine:migrations:migrate` to prepare the database.

---

The Project should now be running and AgenDAV can be accessed on port 8080 which can be changed inside the docker compose file.

Two test account are set in IMAP.

- user pass
- user2 pass2



## Documentation:

### Application Routes:

Routes can be tested with Hurl. The tool can be downloaded [here](https://hurl.dev/docs/installation.html):

To run the tests install hurl and run `tests/AgenDAV/hurl/hurl_it.sh`.


---

| Name              | Route             | Method | Controller                   |
|-------------------|-------------------|--------|------------------------------|
| calendar          | /                 | GET    | AuthenticationController     |
| login             | /login            | GET    | AuthenticationController     |
| POST_login        | /login            | POST   | AuthenticationController     |
| logout            | /logout           | GET    | AuthenticationController     |
| preferences       | /preferences      | GET    | PreferencesController        |
| preferences.save  | /preferences      | POST   | PreferencesController        |
| calendars.list    | /calendars        | GET    | CalendarController           |
| calendar.create   | /calendars        | POST   | CalendarController           |
| calendar.delete   | /calendars/delete | POST   | CalendarController           |
| calendar.save     | /calendars/save   | POST   | CalendarController           |
| events.list       | /events           | GET    | EventController              |
| event.getBase     | /eventbase        | GET    | EventController              |
| event.drop        | /events/drop      | POST   | EventController              |
| event.resize      | /events/resize    | POST   | EventController              |
| event.delete      | /events/delete    | POST   | EventController              |
| event.save        | /events/save      | POST   | EventController              |
| principals.search | /principals       | GET    | tbd                          |
| settings.js       | /jssettings       | GET    | JavaScriptSettingsController |
| GET_keepalive     | /keepalive        | GET    | KeepAliveController          |

---


# Legacy Agendav Readme:

[![Maintenance mode](https://img.shields.io/badge/maintenance_mode-%F0%9F%9A%A7-grey.svg?labelColor=orange)](https://github.com/agendav/agendav/#maintenance-mode)
[![Build Status](https://img.shields.io/github/workflow/status/agendav/agendav/CI/main)](https://github.com/agendav/agendav/actions)
[![Docs](https://readthedocs.org/projects/agendav/badge/?version=latest)](https://agendav.readthedocs.io/)
[![Made With](https://img.shields.io/badge/made_with-php-blue)](https://github.com/agendav/agendav#requirements)
[![License](https://img.shields.io/badge/license-gpl--3.0--or--later-blue.svg)](https://spdx.org/licenses/GPL-3.0-or-later.html)
[![Contribution](https://img.shields.io/badge/contributions_welcome-%F0%9F%94%B0-brightgreen.svg?labelColor=brightgreen)](https://github.com/agendav/agendav/blob/development/CONTRIBUTING.md)

AgenDAV is a CalDAV web client which features an AJAX interface to allow
users to manage their own calendars and shared ones.

![Screenshot](./docs/screenshot.png)

## Requirements

AgenDAV requires:

- A CalDAV server like [Baïkal](http://baikal-server.com/),
  [DAViCal](http://www.davical.org/),
  [Radicale](https://radicale.org/tutorial/), etc
- A web server
- PHP >= 7.2.0
- PHP ctype extension
- PHP mbstring extension
- PHP mcrypt extension
- PHP cURL extension
- A database supported by
  [Doctrine DBAL](https://www.doctrine-project.org/projects/doctrine-dbal/en/2.12/reference/configuration.html#configuration)
  like MySQL, PostgreSQL, SQLite
- Optional: nodejs & npm to build assets (releases include a build)

## Documentation

https://agendav.readthedocs.io/

## Installation

See [installation guide](https://agendav.readthedocs.io/en/latest/admin/installation/)

### Docker Image

Agendav offers no official Docker image. However, you may use unofficial docker images provided by the community instead, for example https://ghcr.io/nagimov/agendav-docker.

## Source

https://github.com/agendav/agendav

## License

GNU General Public License v3.0 or later
https://spdx.org/licenses/GPL-3.0-or-later.html

## Changelog

See [CHANGELOG.md](./CHANGELOG.md)

## Maintenance Mode

AgenDAV is in maintenance mode currently. This means that the maintainers
choose to prioritize stability and compatibility over new features for now.

- There is no active development & new major features are not planned
- New features may be added by PRs however
  - New features may be proposed in issues tickets, send as Pull Requests,
    and the maintainers will review and presumably merge them
- *PRs for bugfixes are welcome* and will be reviewed & merged
- PRs to keep the software compatible with new PHP versions or the like
  are welcome and will be reviewed & merged
- Critical security concerns will be addressed

## Contribution

[Contributions](./CONTRIBUTING.md) are welcome!
