<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Bem-vindo | LIVH Bookstore</title>
    <link rel="stylesheet" href="welcome.css">
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>

<body class="welcome-page">
    <div class="welcome-card">
        <div class="logo">LIVH <span>BOOKSTORE</span></div>

        <h1 id="welcome-title">Bem-vindo ao nosso Acervo</h1>
        <p id="welcome-text">Gerencie seus empréstimos e livros de forma simples e rápida.</p>

        <div id="google_translate_element"></div>

        <div class="actions">
            <a href="index.php" class="btn-enter">Entrar no Sistema</a>
        </div>
    </div>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'pt',
                includedLanguages: 'en,es,fr,de,it', // Idiomas permitidos
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    </script>
</body>

</html>