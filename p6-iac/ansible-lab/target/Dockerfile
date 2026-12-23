FROM ubuntu:24.04
RUN apt-get update \
 && apt-get install -y --no-install-recommends openssh-server python3 sudo \
 && rm -rf /var/lib/apt/lists/* \
 && mkdir -p /run/sshd /home/ubuntu/.ssh \
 && echo "ubuntu ALL=(ALL) NOPASSWD:ALL" > /etc/sudoers.d/ubuntu
COPY start.sh /start.sh
RUN sed -i 's/\r$//' /start.sh   # aman bila tersimpan CRLF (Windows)
CMD ["sh", "/start.sh"]
