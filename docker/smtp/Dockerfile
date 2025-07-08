FROM debian:latest
RUN apt-get update -y && apt-get install -y postfix

COPY main.cf /etc/postfix/
COPY init.sh /init.sh
RUN chmod +x /init.sh

VOLUME ["/mail"]
EXPOSE 25

CMD ["/init.sh"]