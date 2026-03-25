<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Laborator MVC - mvc-test</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#0f0f10;color:#eee;margin:0;padding:24px}
    .container{max-width:1100px;margin:24px auto;background:#161616;border-radius:8px;padding:28px;box-shadow:0 8px 30px rgba(0,0,0,.6)}
    h1,h2{color:#ff6b4a;margin:0 0 12px}
    h3{color:#ffd1b8;margin:0 0 8px}
    p,li{color:#ddd;line-height:1.5}
    pre{background:#0b0b0c;color:#fff;padding:12px;border-radius:6px;overflow:auto}
    ul{margin:8px 0 16px 20px}
    .small{font-size:0.9rem;color:#bbb}
  </style>
</head>
<body>
  <div class="container">
    <h1>Utilizarea Composer și instrumente pentru dezvoltarea proiectelor MVC</h1>

    <h2>1. Scopul lucrării de laborator</h2>
    <p>Scopul acestui laborator este:</p>
    <ul>
      <li>să utilizezi Composer pentru crearea unui proiect PHP de tip MVC</li>
      <li>să înțelegi rolul instrumentelor utilizate în dezvoltarea aplicațiilor MVC</li>
      <li>să recunoști structura unui proiect MVC generat automat</li>
    </ul>

    <h2>2. Sinteză teoretică</h2>
    <h3>2.1 Composer – noțiuni de bază</h3>
    <p>Composer este un manager de pachete PHP folosit pentru descărcarea framework-urilor, gestionarea dependențelor și organizarea proiectelor. Composer nu execută aplicații web, ci pregătește mediul de lucru.</p>

    <h3>2.2 Arhitectura MVC</h3>
    <p>MVC organizează aplicația astfel:</p>
    <ul>
      <li><strong>Model</strong> – gestionează datele (ex. app/Models)</li>
      <li><strong>View</strong> – afișează informațiile (ex. resources/views)</li>
      <li><strong>Controller</strong> – coordonează interacțiunea între Model și View (ex. app/Http/Controllers)</li>
    </ul>

    <h2>3. Instrumente folosite</h2>
    <p class="small">Composer, Terminal/Command Prompt, Visual Studio Code, Artisan (Laravel CLI)</p>

    <h2>4. Verificarea funcționării Composer</h2>
    <p>Rulează în terminal:</p>
    <pre>composer -V</pre>

    <h2>5. Crearea unui proiect MVC cu Composer</h2>
    <p>Exemplu de pași:</p>
    <pre>composer global require laravel/installer
laravel new proiect-mvc</pre>

    <h2>6. Analiza structurii MVC generate</h2>
    <p>Cartografierea principală:</p>
    <ul>
      <li><strong>app/Models</strong> – gestionarea datelor</li>
      <li><strong>app/Http/Controllers</strong> – logica aplicației</li>
      <li><strong>resources/views</strong> – interfața aplicației</li>
      <li><strong>routes/web.php</strong> – legătura URL → Controller</li>
    </ul>

    <h2>7. Utilizarea Artisan</h2>
    <p>Exemplu: crearea unui controller</p>
    <pre>php artisan make:controller TestMvcController</pre>

    <h2>8. Rolul Composer</h2>
    <ul>
      <li>gestionează dependențele</li>
      <li>asigură autoloading</li>
      <li>menține structura organizată</li>
    </ul>

    <h2>9. Rezultatele laboratorului</h2>
    <p>La final se cere: un proiect <strong>mvc-test</strong>, controllerul <strong>TestMvcController</strong>, și fișierul <strong>analiza_mvc.txt</strong>.</p>

    <h2>10. Concluzie</h2>
    <p class="small">Composer este esențial pentru proiecte MVC; Artisan automatizează crearea componentelor.</p>

    <p class="small">Server local: <strong>php artisan serve --host=127.0.0.1 --port=8000</strong></p>
  </div>
</body>
</html>
