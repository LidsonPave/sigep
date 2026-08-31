path = ".env"
with open(path) as f:
    content = f.read()

if "APP_LOCALE=" in content:
    import re
    content = re.sub(r"APP_LOCALE=.*", "APP_LOCALE=pt", content)
else:
    content += "\nAPP_LOCALE=pt\n"

with open(path, "w") as f:
    f.write(content)
print("APP_LOCALE definido para pt no .env")
