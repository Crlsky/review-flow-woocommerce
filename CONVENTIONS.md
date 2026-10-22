## Zredagowany opis modułu

### Cel

Moduł wtyczki WooCommerce wysyła klientowi wiadomość e-mail z prośbą o ocenę zamówienia i produktów z tego zamówienia. W pierwszej wersji wiadomość jest wysyłana od razu po złożeniu zamówienia — bez tygodniowego opóźnienia.

### Ocena zamówienia

Wiadomość zawiera ocenę zamówienia w skali 1–5. Klient wybiera ocenę, a następnie trafia na stronę potwierdzenia. Po zatwierdzeniu ocena zostaje zapisana w metadanych zamówienia WooCommerce.

### Ocena produktu

Przy każdym produkcie z zamówienia znajduje się link do formularza. Formularz pozwala wybrać ocenę od 1 do 5 i dodać komentarz. Zapisana opinia jest powiązana z konkretnym zamówieniem i jego pozycją produktową.

### Zasady bezpieczeństwa i niezawodności

- Linki muszą być weryfikowane na serwerze: zamówienie musi istnieć, a wskazany produkt musi należeć do tego zamówienia.
- Nie należy zapisywać oceny na podstawie samego wejścia w link `GET`. Klient pocztowy może automatycznie otworzyć lub zeskanować link, dlatego zapis powinien nastąpić po wysłaniu formularza metodą `POST`.
- Zamiast traktować adres e-mail jako zabezpieczenie, należy użyć podpisanego tokenu lub klucza zamówienia WooCommerce. Nie należy umieszczać adresu e-mail w URL.
- Wartości oceny trzeba walidować po stronie serwera i ograniczyć do liczb 1–5.
- Wysyłka wiadomości musi być zabezpieczona przed ponownym wysłaniem dla tego samego zamówienia.
- W pierwszej wersji opinie produktowe należy przechowywać przy pozycji zamówienia, a nie publikować jako standardowe recenzje WooCommerce.

## Proponowany harmonogram prac

1. **Ustalenie zakresu i struktury danych**
   - Potwierdzić, że moduł obsługuje standardowy checkout WooCommerce.
   - Ustalić klucze metadanych dla oceny zamówienia, opinii produktowych i informacji o wysłanej wiadomości.
   - Przyjąć podpisany token lub klucz zamówienia jako mechanizm weryfikacji linków.

2. **Obsługa wysyłki e-maila**
   - Podpiąć wysyłkę pod zdarzenie złożenia zamówienia.
   - Pobrać produkty z zamówienia i wygenerować linki do formularzy.
   - Zapisać informację, że wiadomość została wysłana, aby uniknąć duplikatów.

3. **Obsługa ocen**
   - Dodać obsługę stron oceny zamówienia i produktu.
   - Przygotować formularze oraz walidację danych.
   - Zapisywać ocenę zamówienia w metadanych zamówienia, a opinię produktu przy odpowiedniej pozycji zamówienia.

4. **Szablon e-maila i widoków**
   - Przygotować treść e-maila z oceną zamówienia i listą produktów.
   - Dodać widok potwierdzenia oceny zamówienia oraz formularz oceny produktu.
   - Obsłużyć komunikaty o błędnym linku, nieprawidłowych danych i zapisaniu oceny.

5. **Testy i kontrola jakości**
   - Sprawdzić poprawny przepływ dla zamówienia z jednym i wieloma produktami.
   - Zweryfikować błędne tokeny, nieprawidłowe oceny, ponowne wysłanie e-maila i próbę ocenienia produktu spoza zamówienia.
   - Sprawdzić działanie po aktualizacji WooCommerce i WordPressa.

## Proponowane drzewo plików

Zakładając, że główny plik wtyczki już istnieje:

```text
rewiev-flow-woocommerce/
├── rewiev-flow-woocommerce.php
├── includes/
│   ├── class-review-flow.php
│   ├── class-review-email.php
│   ├── class-review-routes.php
│   ├── class-review-submission.php
│   └── class-review-storage.php
├── templates/
│   ├── email-review-request.php
│   ├── rate-order.php
│   ├── rate-product.php
│   └── review-result.php
├── assets/
│   ├── css/
│   │   └── review-flow.css
│   └── js/
│       └── review-flow.js
└── tests/
    ├── test-review-email.php
    ├── test-review-routes.php
    └── test-review-submission.php
```

### Odpowiedzialność plików

- `rewiev-flow-woocommerce.php` — ładowanie klas i uruchomienie modułu.
- `class-review-flow.php` — rejestracja hooków WooCommerce i koordynacja modułu.
- `class-review-email.php` — przygotowanie i wysyłka wiadomości e-mail.
- `class-review-routes.php` — rejestracja i obsługa adresów stron ocen.
- `class-review-submission.php` — obsługa formularzy, walidacja i zabezpieczenie żądań.
- `class-review-storage.php` — zapis i odczyt metadanych zamówień oraz pozycji zamówienia.
- `templates/` — szablony wiadomości, formularzy i komunikatów.
- `assets/` — style i skrypty interfejsu.
- `tests/` — testy wysyłki, routingu i zapisu ocen.
