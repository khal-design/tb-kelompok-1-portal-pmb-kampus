# tunggu kunci publik dari control, pasang, jalankan sshd
while [ ! -f /keys/id_ed25519.pub ]; do sleep 1; done
cp /keys/id_ed25519.pub /home/ubuntu/.ssh/authorized_keys
chown -R ubuntu:ubuntu /home/ubuntu/.ssh \
  && chmod 700 /home/ubuntu/.ssh \
  && chmod 600 /home/ubuntu/.ssh/authorized_keys
exec /usr/sbin/sshd -D
