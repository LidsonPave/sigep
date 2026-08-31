path = "resources/css/app.css"
with open(path) as f:
    content = f.read()

if "--color-navy-700" not in content:
    content = content.replace(
        "--color-navy-800: #1e293b;",
        "--color-navy-700: #1e3a5f;\n  --color-navy-800: #1e293b;"
    )
    with open(path, "w") as f:
        f.write(content)
    print("Token --color-navy-700 adicionado.")
else:
    print("Token já existia, nada alterado.")
