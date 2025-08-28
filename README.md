# AgenDAV - CalDAV web client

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

# Asset Compilation:

Compilation is intended to be done with a docker container.

`docker compose up gulp --build`

If you don't have Docker at your disposal follow these steps:

1. Move the `package.json` and `gulpfile.js` from the `./docker/gulp` directory to the `./agendav` directory
2. Make sure you have `Node-js 14` installed.
3. Install Gulp globally: `npm install --global gulp-cli`
4. Install npm packages: `npm install`
5. Install Gulp & extensions: `npm install gulp gulp-less gulp-clean-css gulp-uglify gulp-dust`
6. compile assets by running the `gulpfile.js` file with `gulp`.


# AgenDAV Routes:

hurl download:

https://hurl.dev/docs/installation.html

Total Routes: **18**

---

## Authentication Routes
| Name            | Path       | Methods | Controller                                            |
|-----------------|------------|---------|-------------------------------------------------------|
| login           | /login     | GET     | \AgenDAV\Controller\Authentication::loginAction       |
| POST_login      | /login     | POST    | \AgenDAV\Controller\Authentication::loginAction       |
| logout          | /logout    | GET     | \AgenDAV\Controller\Authentication::logoutAction      |

---

## User Preferences
| Name                 | Path            | Methods | Controller                                                     |
|----------------------|-----------------|---------|----------------------------------------------------------------|
| preferences          | /preferences    | GET     | \AgenDAV\Controller\Preferences::indexAction                   |
| preferences.save     | /preferences    | POST    | \AgenDAV\Controller\Preferences::saveAction                    |

---

## Calendar Management
| Name             | Path                  | Methods | Controller                                                              |
|------------------|-----------------------|---------|-------------------------------------------------------------------------|
| calendars.list   | /calendars            | GET     | \AgenDAV\Controller\Calendars\Listing::doAction                         |
| calendar.create  | /calendars            | POST    | \AgenDAV\Controller\Calendars\Create::doAction                          |
| calendar.delete  | /calendars/delete     | POST    | \AgenDAV\Controller\Calendars\Delete::doAction                          |
| calendar.save    | /calendars/save       | POST    | \AgenDAV\Controller\Calendars\Save::doAction                            |

---

## Event Management
| Name             | Path                  | Methods | Controller                                                               |
|------------------|-----------------------|---------|--------------------------------------------------------------------------|
| events.list      | /events               | GET     | \AgenDAV\Controller\Event\Listing::doAction                              |
| event.getBase    | /eventbase            | GET     | \AgenDAV\Controller\Event\GetBase::doAction                              |
| event.drop       | /events/drop          | POST    | \AgenDAV\Controller\Event\Drop::doAction                                 |
| event.resize     | /events/resize        | POST    | \AgenDAV\Controller\Event\Resize::doAction                               |
| event.delete     | /events/delete        | POST    | \AgenDAV\Controller\Event\Delete::doAction                               |
| event.save       | /events/save          | POST    | \AgenDAV\Controller\Event\Save::doAction                                 |

---

## Principals Search
| Name                | Path        | Methods | Controller                                   |
|---------------------|-------------|---------|----------------------------------------------|
| principals.search   | /principals | GET     | \AgenDAV\Controller\Principals::search       |

---

## JavaScript Settings
| Name          | Path         | Methods | Controller                                            |
|--------------|--------------|---------|--------------------------------------------------------|
| settings.js  | /jssettings  | GET     | \AgenDAV\Controller\JavaScriptCode::settingsAction     |

---

## Utility
| Name             | Path        | Methods | Controller |
|------------------|-------------|---------|------------|
| GET_keepalive    | /keepalive  | GET     | {}         |

---

**Environment:** Production  
**Debug Mode:** Disabled