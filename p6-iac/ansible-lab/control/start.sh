# buat pasangan SSH key sekali, dibagikan ke web1/web2 lewat volume
[ -f /keys/id_ed25519 ] || \
  ssh-keygen -t ed25519 -N "" -f /keys/id_ed25519 -C control
exec sleep infinity
