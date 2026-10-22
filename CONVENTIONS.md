# review flow woocommerce
Jest to plugin do wordpressa z wtyczką woocommerce (wtyczka wymagana).

Plugin ma za zadanie po złożeniu zamówienia (tutaj chyba dobrze by było odczekać np tydzień ale na razie zróbmy od razu po wysłaniu zamówienia) wysłać email do klienta z ankietą dotyczącą oceny zamówienia i oceny poszczególnych produktów.

Mail będzie zawierał ocenie samego zamówienia od 1 do 5 i tutaj mam poropozycje taką

Po kliknięciu na daną ocene w mailu bedzie przekierowanie na adres z parametrami 

`sklep.pl/nazwapluginu/rateorder?orderId=*&email=*&rate=*`

i po prostu będzie się ocena zapisywała na razie w meta zamówienia w woocommerce.

Niżej w mailu będziemy mieli poszczególne produkty z zamówienia i pod każdym będzie przycisk oceń, który wg. mojego pomysłu by przenosił klienta na formularz po linku np

`sklep.pl/nazwapluginu/rateproduct?orderId=*&email=*&productId=*`

i tam będzie formularz z komentarzem i gwiazdkami 1-5 do oceny, te gwiazdki juz gdzieś mam zrobione na razie zróbmy prosty select
