FROM debian:bookworm
RUN apt-get update -y && apt-get upgrade -y && apt-get install dovecot-core -y && apt-get install -y dovecot-imapd

COPY dovecot.conf /etc/dovecot/dovecot.conf
COPY users.conf /etc/dovecot/users.conf
CMD ["dovecot", "-F"]

VOLUME ["/mail"]
EXPOSE 143
