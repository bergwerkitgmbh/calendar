#!/bin/sh

postmap /etc/postfix/virtual
postfix start-fg