import yaml, requests

# Cache config at first use
_cfg_cache = None


def _get_cfg():
    global _cfg_cache
    if _cfg_cache is None:
        with open("config/alerts.yaml", "r", encoding="utf-8") as f:
            _cfg_cache = yaml.safe_load(f).get("telegram", {})
    return _cfg_cache


def telegram_send(message: str, extra=None):
    cfg = _get_cfg()
    token = cfg.get("bot_token", "")
    chat_id = cfg.get("chat_id", "")
    if not token or not chat_id:
        return
    text = message
    if extra:
        text += "\n" + "\n".join([f"{k}: {v}" for k, v in extra.items()])
    url = f"https://api.telegram.org/bot{token}/sendMessage"
    try:
        requests.post(url, json={"chat_id": chat_id, "text": text}, timeout=5)
    except Exception:
        pass
