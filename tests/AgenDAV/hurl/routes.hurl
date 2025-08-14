
GET http://127.0.0.1:8080/
HTTP 302
Location: /login

# open login page
GET http://127.0.0.1:8080/login
HTTP 200
[Asserts]
xpath "count(//div)" == 8   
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
Location: /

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
jsonpath "$.message" exists

# calendar data query
GET http://127.0.0.1:8080/calendars
HTTP 200
[Asserts]
jsonpath "$.['data'].[0].['url']" exists
jsonpath "$.['data'].[0].['calendar']" exists
jsonpath "$.['data'].[0].['displayname']" exists
jsonpath "$.['data'].[0].['color']" exists
jsonpath "$.['data'].[0].['order']" exists
jsonpath "$.['data'].[0].['ctag']" exists
jsonpath "$.['data'].[0].['is_owned']" exists
jsonpath "$.['data'].[0].['is_shared']" exists
jsonpath "$.['data'].[0].['owner']" exists
jsonpath "$.['data'].[0].['writable']" exists
jsonpath "$.['data'].[0].['shares']" exists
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
[Asserts]
jsonpath "$.['result']" exists
jsonpath "$.['message']" exists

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
[Asserts]
jsonpath "$.[0].['calendar']" exists
jsonpath "$.[0].['href']" exists
jsonpath "$.[0].['etag']" exists
jsonpath "$.[0].['uid']" exists
jsonpath "$.[0].['title']" exists
jsonpath "$.[0].['start']" exists
jsonpath "$.[0].['end']" exists
jsonpath "$.[0].['allDay']" exists
jsonpath "$.[0].['orig_allday']" exists
jsonpath "$.[0].['location']" exists
jsonpath "$.[0].['icalendar_class']" exists
jsonpath "$.[0].['transp']" exists
jsonpath "$.[0].['description']" exists
jsonpath "$.[0].['id']" exists
jsonpath "$.[0].['reminders']" exists

# eventbase
GET http://127.0.0.1:8080/eventbase?calendar=%2Fcaldav.php%2Fuser%2Fcalendar%2F&timezone=Europe%2FMadrid&uid={{uid}}
HTTP 200
[Asserts]
jsonpath "$.['calendar']" exists
jsonpath "$.['href']" exists
jsonpath "$.['etag']" exists
jsonpath "$.['uid']" exists
jsonpath "$.['title']" exists
jsonpath "$.['start']" exists
jsonpath "$.['end']" exists
jsonpath "$.['allDay']" exists
jsonpath "$.['orig_allday']" exists
jsonpath "$.['location']" exists
jsonpath "$.['icalendar_class']" exists
jsonpath "$.['transp']" exists
jsonpath "$.['description']" exists
jsonpath "$.['id']" exists
jsonpath "$.['reminders']" exists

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
[Asserts]
jsonpath "$.['result']" exists
jsonpath "$.['message']" exists

# query test events again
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
[Asserts]
jsonpath "$.['result']" exists
jsonpath "$.['message']" exists

# delete the event
#POST http://127.0.0.1:8080/events/delete
#[Form]
#calendar: \/caldav.php\/user\/calendar\/
#uid: {{uid}}
#href: {{href}}
#etag: {{etag}}
#recurrence_id:
#_token: {{csrf}}
#HTTP 200
#[Asserts]
#jsonpath "$.['result']" exists
#jsonpath "$.['message']" exists

# change the calendar
POST http://127.0.0.1:8080/calendars/save
[Form]
_token: {{csrf}}
calendar: {{c_path}}
is_shared: false
is_owned: true
displayname: testtest
calendar_color: \#03A9F4
HTTP 200
[Asserts]
jsonpath "$.['result']" exists
jsonpath "$.['message']" exists

# delete the calendar
POST http://127.0.0.1:8080/calendars/delete
[Form]
_token: {{csrf}}
calendar: {{c_path}}
HTTP 200
[Asserts]
jsonpath "$.['result']" exists
jsonpath "$.['message']" exists

# get preferences page
GET http://127.0.0.1:8080/preferences
HTTP 200
[Asserts]
xpath "count(//div)" == 18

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
Location: /

GET http://127.0.0.1:8080/jssettings
HTTP 200
[Asserts]
body contains "AgenDAVConf"

# logout
GET	http://127.0.0.1:8080/logout
HTTP 302

