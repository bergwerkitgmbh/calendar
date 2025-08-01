#!/bin/sh

chmod 777 /mail

postmap /etc/postfix/virtual
postfix start-fg