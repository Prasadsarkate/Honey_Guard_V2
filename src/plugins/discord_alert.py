import yaml, requests

# Cache config at first use
_cfg_cache = None


def _get_cfg():
    global _cfg_cache
    if _cfg_cache is None:
        with open("config/alerts.yaml", "r", encoding="utf-8") as f:
            _cfg_cache = yaml.safe_load(f).get("discord", {})
    return _cfg_cache


def discord_send(message: str, extra=None):
    cfg = _get_cfg()
    url = cfg.get("webhook_url", "")
    if not url:
        return
    content = message
    if extra:
        content += "\n" + "\n".join([f"{k}: {v}" for k, v in extra.items()])
    try:
        requests.post(url, json={"content": content}, timeout=5)
    except Exception:
        pass
