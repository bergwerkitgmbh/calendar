
GET http://127.0.0.1:8080/
HTTP 302

# open login page
GET http://127.0.0.1:8080/login
HTTP 200
[Captures]
csrf: xpath "string(//input[@name='_token']/@value)"

# post login data
POST http://127.0.0.1:8080/login
[Form]
_token: {{csrf}}
user: user
password: pass
login: Log in
HTTP 302

# get preferences page
GET http://127.0.0.1:8080/preferences
HTTP 200

# create a test calendar
POST http://127.0.0.1:8080/calendars
[Form]
_token: {{csrf}}
is_shared: false
is_owned: false
displayname: TestCalendar
calendar_color: \#03A9F4
HTTP 200
[Asserts]
jsonpath "$.result" exists

# calendar data query
GET http://127.0.0.1:8080/calendars
HTTP 200
[Asserts]
jsonpath "$.data" exists
[Captures]
c_path: jsonpath "$['data'][3]['calendar']"

# create an event
POST http://127.0.0.1:8080/events/save
[Form]
_token: {{csrf}}
summary: testSummary
location: testLocation
calendar: /caldav.php/user/calendar/
start: 2035-08-01T06:30:00.000Z
start_date: 2035-08-01
start_time: 08:30
end: 2035-08-01T07:30:00.000Z
end_date: 2035-08-01
end_time: 09:30
description: TestDescription
fixed_repeat_rule: 
rrule: 
rrule_original: 
repeat_frequency: -1
repeat_interval: 1
repeat_by_month_day: 
repeat_ends: never
repeat_count: 1
repeat_until_date: 
repeat_until: 
class: PUBLIC
transp: OPAQUE
timezone: Europe/Madrid
HTTP 200

# query test events
GET http://127.0.0.1:8080/events?calendar=/caldav.php/user/calendar/&start=2035-07-30&end=2035-09-03&timezone=Europe/Madrid&_=1754980297156
[Form]
calendar: \/caldav.php\/user\/calendar
start: 2025-07-28
end: 2025-09-01
timezone: Europe\/Madrid
HTTP 200
[Captures]
etag: jsonpath "$[0]['etag']"
uid: jsonpath "$[0]['uid']"
href: jsonpath "$[0]['href']"

# eventbase
GET http://127.0.0.1:8080/eventbase?calendar=%2Fcaldav.php%2Fuser%2Fcalendar%2F&timezone=Europe%2FMadrid&uid={{uid}}
HTTP 200


# event/drop
POST http://127.0.0.1:8080/events/drop
[Form]
uid: {{uid}}
calendar: \/caldav.php\/user\/calendar\/
etag: {{etag}}
delta: 0
allday: false
was_allday: false
timezone: Europe/Madrid
_token: {{csrf}}
HTTP 200

# event/resize
POST http://127.0.0.1:8080/events/resize
[Form]
uid: {{uid}}
_token: {{csrf}}
calendar: \/caldav.php\/user\/calendar\/
etag: {{etag}}
delta: 0
allday: false
was_allday: false
timezone: Europe\/Madrid
HTTP 200

# delete the event
POST http://127.0.0.1:8080/events/delete
[Form]
calendar: \/caldav.php\/user\/calendar\/
uid: {{uid}}
href: {{href}}
etag: {{etag}}
recurrence_id: 
_token: {{csrf}}

# change the calendar
POST http://127.0.0.1:8080/calendars/save
[Form]
_token: {{csrf}}
calendar: {{c_path}}
is_shared: false
is_owned: true
displayname: testtest
calendar_color: \#03A9F4

# delete the calendar
POST http://127.0.0.1:8080/calendars/delete
[Form]
_token: {{csrf}}
calendar: {{c_path}}
HTTP 200

GET	http://127.0.0.1:8080/preferences
HTTP 200

POST http://127.0.0.1:8080/preferences
[Form]
_token: {{csrf}}
language: de_DE
date_format: ymd
time_format: 24
weekstart: 1
timezone: Europe/Madrid
default_calendar: \/caldav.php\/user\/calendar\/
default_view: month
show_week_nb: false
show_now_indicator: true
list_days: 7
HTTP 302

GET http://127.0.0.1:8080/jssettings
HTTP 200


# logout
GET	http://127.0.0.1:8080/logout
HTTP 302

