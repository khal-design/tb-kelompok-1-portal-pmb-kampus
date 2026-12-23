terraform {
  required_providers {
    neon = {
      source  = "kislerdm/neon"
      version = "~> 0.18.0"
    }
  }
}
provider "neon" {} # API key dibaca dari env NEON_API_KEY
variable "nim" {
  type = string
}
variable "org_id" {
  type = string
}
resource "neon_project" "db" {
  name      = "db-${var.nim}"
  region_id = "aws-ap-southeast-1" # Singapura (belum ada region Indonesia)
  org_id    = var.org_id
  # paket Free: riwayat maks. 6 jam (bawaan provider 1 hari ditolak)
  history_retention_seconds = 21600
}
output "connection_uri" {
  value     = neon_project.db.connection_uri
  sensitive = true
}
