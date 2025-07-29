<p align="center"><img src="https://github.com/user-attachments/assets/56e4947f-1c84-486c-be5f-7105d1fa4264" alt="logo" /></p>

# Horus

Horus is a private anti-cheat for Minecraft: Bedrock Edition servers (used by my own network named Saru).  
This anticheat was also sold for Valea server which is owned by @xKaOz, a perfect friend of ours.

---

## Why « Horus »?

Horus is the son of Osiris and Isis, the divine child of the sacred triad. He is one of the many gods associated with the falcon.  
His name means “he who is above.”  
That's simply why I called it Horus — because an AntiCheat is above everything and watching you during your experience on the server. 👀

---

## Planned Features

- [ ] Banwaves
- [x] Configurable checks

---

## Current Detections

All detections are modular and configurable via settings. You can disable a specific check type (e.g. Xray) if you don’t need it.

| Category        | Check ID | Description                                                                                                           |
|-----------------|----------|-----------------------------------------------------------------------------------------------------------------------|
| **Reach**       | **A**    | Detects if a player attacks from a distance beyond allowed range (based on ping and position calculations)            |
|                 | **B**    | Evaluates horizontal distance and target behavior (e.g., sprinting, looking direction) to determine if reach is legit |
| **KillAura**    | **A**    | Flags players who hit multiple entities in the same server tick                                                       |
|                 | **B**    | Detects hits performed without arm swing animation (common in hacked clients)                                         |
| **AutoClicker** | **A**    | Detects players exceeding an abnormally high CPS threshold (> 20 CPS)                                                 |
|                 | **B**    | Tracks high CPS over a 10-second sliding window                                                                       |
|                 | **C**    | Detects sudden spikes in CPS between ticks                                                                            |
|                 | **D**    | Flags players who quickly return to high CPS after a dip                                                              |
|                 | **E**    | Analyzes CPS variance for inhumanly consistent clicking patterns                                                      |
| **Aim**         | **A**    | *(Coming soon...)*                                                                                                    |
| **ChatFilter**  | —        | AntiSpam, AntiLink, Cooldown, AntiBadwords                                                                            |

Each detection has its own violation threshold (default: 5), and actions like alerts or kicks are triggered once exceeded.

---

## 📜 License

This project is licensed under the **GNU LGPL v3.0 or later**.  
See the `LICENSE` file for more details.

---

## ✨ Credits

Developed for the **Horus** project — a modular and extensible anticheat for PocketMine-MP.
