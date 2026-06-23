# 02-nat-port-forwarding.md

# Tutorial NAT Port Forwarding VirtualBox

## Tujuan

NAT Port Forwarding digunakan agar layanan di Ubuntu Server VM bisa diakses dari laptop/PC host walaupun jaringan VirtualBox memakai mode NAT.

Contoh:

```text
localhost:2222  → SSH Ubuntu Server
localhost:8080  → Website Nginx
localhost:8443  → Wazuh Dashboard
```

## 1. Matikan VM

Sebelum mengatur port forwarding, matikan Ubuntu Server:

```bash
sudo poweroff
```

## 2. Buka Pengaturan Network

Di VirtualBox:

1. Pilih VM Ubuntu Server
2. Klik **Settings**
3. Masuk ke **Network**
4. Adapter 1:

   * Enable Network Adapter: aktif
   * Attached to: NAT
5. Klik **Advanced**
6. Klik **Port Forwarding**

## 3. Tambahkan Rule Port Forwarding

Tambahkan rule berikut:

| Name            | Protocol | Host IP   | Host Port | Guest IP  | Guest Port |
| --------------- | -------- | --------- | --------: | --------- | ---------: |
| SSH             | TCP      | 127.0.0.1 |      2222 | kosongkan |         22 |
| Website         | TCP      | 127.0.0.1 |      8080 | kosongkan |         80 |
| Wazuh Dashboard | TCP      | 127.0.0.1 |      8443 | kosongkan |        443 |

Setelah itu klik **OK**.

## 4. Jalankan VM

Nyalakan kembali Ubuntu Server VM.

## 5. Tes SSH

Install SSH Server jika belum ada:

```bash
sudo apt update
sudo apt install openssh-server -y
sudo systemctl enable --now ssh
```

Tes dari laptop/PC host:

```bash
ssh username_ubuntu@127.0.0.1 -p 2222
```

Contoh:

```bash
ssh andriana@127.0.0.1 -p 2222
```

## 6. Tes Website

Setelah Nginx aktif, buka browser host:

```text
http://localhost:8080
```

## 7. Tes Wazuh Dashboard

Setelah Wazuh selesai diinstall, buka browser host:

```text
https://localhost:8443
```

Jika muncul peringatan sertifikat, pilih **Advanced** lalu lanjutkan.
