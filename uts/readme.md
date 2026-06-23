# README.md

# UTS Instalasi Wazuh dan Website di Ubuntu Server VirtualBox

## Tujuan

Repository ini berisi catatan instalasi:

1. Ubuntu Server di VirtualBox
2. NAT Port Forwarding VirtualBox
3. Instalasi Wazuh all-in-one
4. Deploy website catatan menggunakan Nginx
5. Troubleshooting error umum

## Topologi

```text
Laptop / PC Host
│
├─ Browser:
│  ├─ Website Catatan: http://localhost:8080
│  └─ Wazuh Dashboard: https://localhost:8443
│
└─ SSH:
   └─ ssh user@127.0.0.1 -p 2222

VirtualBox NAT
│
└─ Ubuntu Server VM
   ├─ SSH Server port 22
   ├─ Nginx Website port 80
   └─ Wazuh Dashboard port 443
```

## Alur Pengerjaan

1. Install Ubuntu Server di VirtualBox
2. Atur jaringan VirtualBox ke mode NAT
3. Tambahkan NAT Port Forwarding
4. Install SSH Server
5. Install Wazuh
6. Install Nginx
7. Deploy website ke `/var/www/html`
8. Akses website dan dashboard dari browser host

## Port Forwarding yang Digunakan

| Fungsi          | Host Port | Guest Port | Akses dari Host              |
| --------------- | --------: | ---------: | ---------------------------- |
| SSH             |      2222 |         22 | `ssh user@127.0.0.1 -p 2222` |
| Website         |      8080 |         80 | `http://localhost:8080`      |
| Wazuh Dashboard |      8443 |        443 | `https://localhost:8443`     |

## Catatan Penting

Jangan upload password Wazuh ke GitHub, terutama jika repository bersifat public.
