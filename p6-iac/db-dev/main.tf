terraform {
  required_providers {
    docker = {
      source  = "kreuzwerker/docker"
      version = "~> 3.6"
    }
  }
}
provider "docker" {} # baca DOCKER_HOST
variable "nim" {
  type = string
}
variable "db_password" {
  type      = string
  sensitive = true
}
resource "docker_network" "tb" {
  name = "tb-${var.nim}"
}
resource "docker_volume" "data" {
  name = "dbdata-${var.nim}"
}
resource "docker_image" "postgres" {
  name         = "postgres:17-alpine"
  keep_locally = true # destroy tidak menghapus image (dipakai lagi di P7)
}
resource "docker_container" "db" {
  name  = "db-${var.nim}"
  image = docker_image.postgres.image_id
  env   = ["POSTGRES_USER=app", "POSTGRES_PASSWORD=${var.db_password}"]
  networks_advanced {
    name = docker_network.tb.name
  }
  volumes {
    volume_name    = docker_volume.data.name
    container_path = "/var/lib/postgresql/data"
  }
}
output "db_host" {
  value = "${docker_container.db.name}:5432 (jaringan ${docker_network.tb.name})"
}
