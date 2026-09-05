path = "resources/views/relatorios/pdf/_estilos.blade.php"
with open(path) as f:
    content = f.read()

old = """.marca-dagua-texto {
    position: fixed; top: 340px; left: 90px;
    font-size: 90px; font-weight: bold; color: #000000; opacity: 0.04;
    transform: rotate(-30deg);
}
.marca-dagua-imagem { position: fixed; top: 280px; left: 180px; opacity: 0.05; }"""

new = """.marca-dagua-texto {
    position: fixed;
    top: 380px;
    left: -80px;
    width: 750px;
    text-align: center;
    font-size: 130px;
    font-weight: bold;
    letter-spacing: 6px;
    color: #000000;
    opacity: 0.045;
    transform: rotate(-30deg);
}"""

if old in content:
    content = content.replace(old, new, 1)
    with open(path, "w") as f:
        f.write(content)
    print("OK")
else:
    print("ATENCAO: padrao nao encontrado")
