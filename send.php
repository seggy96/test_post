<?php
// Kontrola, zda byla data odeslána metodou POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Získání a očištění dat z formuláře
    $jmeno = htmlspecialchars(trim($_POST["jmeno"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $zprava = htmlspecialchars(trim($_POST["zprava"]));

    // Základní validace (pro jistotu)
    if (empty($jmeno) || empty($email) || empty($zprava) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Vyplňte prosím všechna pole správně. <a href='index.html'>Zpět na formulář</a>";
        exit;
    }

    // Nastavení e-mailu
    $prijemce = "david.severa@educanet.cz";
    $predmet = "Nová zpráva z webového formuláře od: " . $jmeno;

    // Obsah samotné zprávy
    $obsah = "Získali jste novou zprávu z kontaktního formuláře.\n\n";
    $obsah .= "Jméno: $jmeno\n";
    $obsah .= "E-mail: $email\n\n";
    $obsah .= "Zpráva:\n$zprava\n";

    // Hlavičky e-mailu (aby šlo přímo odpovědět odesílateli)
    $hlavicky = "From: webmaster@tvojedomena.cz\r\n"; // Zde ideálně zadej e-mail na své doméně
    $hlavicky .= "Reply-To: $email\r\n";
    $hlavicky .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Odeslání e-mailu
    if (mail($prijemce, $predmet, $obsah, $hlavicky)) {
        echo "Děkujeme! Vaše zpráva byla úspěšně odeslána. <a href='index.html'>Zpět na web</a>";
    } else {
        echo "Jejda! Došlo k chybě při odesílání zprávy. Zkuste to prosím později. <a href='index.html'>Zpět na web</a>";
    }

} else {
    // Pokud někdo přistoupí na send.php přímo
    echo "K tomuto souboru nelze přistoupit přímo.";
}
?>
