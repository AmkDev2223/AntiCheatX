# 🛡️ AntiCheatX 🛡️
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![Platform](https://img.shields.io/badge/platform-PocketMine--MP-yellow)
![Api](https://img.shields.io/badge/api-5.0.0-blue)
---

## 📝 Descripción

AntiCheatX is a basic hack detector with good features and easy to use

- ⚔️ **Reach:** Detects hits from an unusual distance
- 🎯 **KillAura:** Detects hits from an unusual angle
- 🤖 **AutoClick:** Detects irregular hit patterns

The plugin alerts all the staffs with the permission `alerts.permission`. the plugin also have a support for send the alerts to a discord webhook.

---

## 🚀 Features

- ✔️ Detection of **Reach**, **KillAura** y **AutoClick** in real time.  
- 📢 Alert system in chat for the stafts with permission `alerts.permission`.  
- 🔗 Alerts in discord with a webhook.  
- ⚙️ A command `/warnings`:  
  - `/warnings <player>`: Shows the following warnings of a player.  
  - `/warnings reset <player>`: Reset all the warnings of a player.  
  - `/warnings remove <player> <type>`: Cleans all the warnings of a type from a player (`AutoClick`, `KillAura`, `Reach`).  

---

## 🔐 Permission

| Permission                     | Description                                     |
|-----------------------------|------------------------------------------------|
| `warning.command.permission` | You can use the command `/warnings`.            |
| `alerts.permission`          | You can see the chat alerts.|

---

## ⚙️ Configuration

Configurate the discord webhook url in `config.yml`:

```yaml
webhook-url: "https://discord.com/api/webhooks/tu-webhook-aqui"