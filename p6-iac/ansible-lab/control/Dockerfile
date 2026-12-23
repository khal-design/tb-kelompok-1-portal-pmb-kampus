FROM python:3.12-slim
RUN apt-get update \
 && apt-get install -y --no-install-recommends openssh-client curl \
 && rm -rf /var/lib/apt/lists/* \
 && pip install --no-cache-dir ansible-core==2.21.5
COPY start.sh /start.sh
RUN sed -i 's/\r$//' /start.sh   # aman bila tersimpan CRLF (Windows)
CMD ["sh", "/start.sh"]
