terraform {
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
  }
}
# provider aws diarahkan ke LocalStack di laptop, bukan ke AWS sungguhan;
# kunci "test" cukup karena LocalStack menerima kunci apa saja
provider "aws" {
  region                      = "ap-southeast-3" # Jakarta
  access_key                  = "test"
  secret_key                  = "test"
  skip_credentials_validation = true
  skip_requesting_account_id  = true
  s3_use_path_style           = true
  endpoints {
    s3 = "http://localhost:4566" # alamat LocalStack
  }
}
variable "nim" {
  type = string
}
resource "aws_s3_bucket" "file" {
  bucket = "tb-${var.nim}-file"
}
resource "aws_s3_bucket_public_access_block" "file" {
  bucket                  = aws_s3_bucket.file.id
  block_public_acls       = true
  block_public_policy     = true
  ignore_public_acls      = true
  restrict_public_buckets = true
}
output "bucket" {
  value = aws_s3_bucket.file.bucket
}
