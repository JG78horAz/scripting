# Systemdokumentation: Veranstaltungsportal mit PHP und MySQL

## 1. Allgemeine Lösungsidee

Dieses Projekt ist ein einfaches Veranstaltungsportal. Besucherinnen und Besucher können Veranstaltungen ohne Anmeldung durchsuchen und ansehen. Für das Anlegen einer Veranstaltung oder das Melden zur Teilnahme ist eine Registrierung und Anmeldung erforderlich.

Angemeldete Benutzerinnen und Benutzer können eigene Veranstaltungen erstellen, bearbeiten und löschen. Außerdem können sie sich für Veranstaltungen anderer Benutzerinnen und Benutzer anmelden oder ihre Teilnahme wieder stornieren.

Die Anwendung wurde mit PHP und MySQL umgesetzt und läuft lokal über XAMPP.

## 2. Funktionen

### Ohne Anmeldung

- Veranstaltungen anzeigen
- Detailansicht einer Veranstaltung öffnen
- Teilnehmerinnen und Teilnehmer einer Veranstaltung ansehen
- Veranstaltungen suchen
- Nach Kategorie filtern

### Mit Anmeldung

- Registrieren
- Einloggen
- Ausloggen
- Neue Veranstaltung erstellen
- An Veranstaltung teilnehmen
- Teilnahme stornieren
- Eigene Veranstaltungen ansehen
- Veranstaltungen, an denen man teilnimmt, ansehen
- Eigene Veranstaltungen bearbeiten
- Eigene Veranstaltungen löschen

## 3. Datenbankmodell

Die Daten werden in einer MySQL-Datenbank gespeichert. Die Kategorien sind als eigene Entität modelliert. Die Teilnahme an Veranstaltungen wird über eine Zwischentabelle abgebildet.

```mermaid
erDiagram
    users {
        INT id PK
        VARCHAR username
        VARCHAR password_hash
        TIMESTAMP created_at
    }

    categories {
        INT id PK
        VARCHAR name
    }

    events {
        INT id PK
        VARCHAR title
        TEXT description
        DATETIME event_datetime
        VARCHAR location
        INT category_id FK
        INT creator_id FK
        INT max_participants
        TIMESTAMP created_at
    }

    event_participants {
        INT event_id PK, FK
        INT user_id PK, FK
        TIMESTAMP registered_at
    }

    users ||--o{ events : erstellt
    categories ||--o{ events : kategorisiert
    users ||--o{ event_participants : meldet_sich_an
    events ||--o{ event_participants : hat_teilnehmer
```

### Tabellen

#### users

Speichert registrierte Benutzerinnen und Benutzer.

Wichtige Felder:

- id
- username
- password_hash

Das Passwort wird nicht im Klartext gespeichert, sondern als Hash.

#### categories

Speichert Veranstaltungskategorien.

Beispiele:

- Sport
- Musik
- Bildung
- Kultur
- Technik
- Sonstiges

#### events

Speichert Veranstaltungen mit Titel, Beschreibung, Datum/Uhrzeit, Ort, Kategorie, Erstellerin bzw. Ersteller und optionaler maximaler Teilnehmerzahl.

#### event_participants

Speichert, welche Benutzerinnen und Benutzer für welche Veranstaltungen angemeldet sind.

Die Kombination aus event_id und user_id ist der Primärschlüssel. Dadurch kann sich dieselbe Person nicht mehrfach für dieselbe Veranstaltung anmelden.

## 4. Architektur und Projektstruktur

Die Anwendung orientiert sich am Model-View-Controller-Muster. Controller nehmen Requests entgegen, verwenden Services für Geschäftslogik und geben Daten an Views weiter. Views enthalten die HTML-Ausgabe. Repositories kapseln den Datenbankzugriff.

Zusätzlich wurde Infrastruktur wie Datenbankverbindung, Session-Verwaltung und View-Rendering getrennt von der eigentlichen Geschäftslogik umgesetzt.

```text
projektarbeit-JG78horAz/
│
├── config/
│   └── config.php
│
├── database/
│   └── schema.sql
│
├── public/
│   ├── index.php
│   └── assets/
│       └── style.css
│
├── src/
│   ├── Controller/
│   │   ├── AuthController.php
│   │   └── EventController.php
│   │
│   ├── Core/
│   │   ├── Database.php
│   │   ├── Session.php
│   │   └── View.php
│   │
│   ├── Repository/
│   │   ├── CategoryRepository.php
│   │   ├── EventRepository.php
│   │   └── UserRepository.php
│   │
│   ├── Service/
│   │   ├── AuthService.php
│   │   └── EventService.php
│   │
│   └── View/
│       ├── events_detail.php
│       ├── events_form.php
│       ├── events_index.php
│       ├── events_my.php
│       ├── events_search.php
│       ├── home.php
│       ├── layout.php
│       ├── login.php
│       └── register.php
│
├── DOKUMENTATION.md
└── README.md
```

## 5. Technische Umsetzung

### Einstiegspunkt

Die Datei `public/index.php` ist der zentrale Einstiegspunkt der Anwendung. Dort werden Session, Autoloading, Datenbankverbindung, Repositories, Services und Controller initialisiert.

Die Navigation erfolgt über den GET-Parameter `action`, zum Beispiel:

```text
index.php?action=events
index.php?action=login
index.php?action=event_create
```

### Datenbankzugriff

Der Datenbankzugriff erfolgt über PDO. SQL-Abfragen werden in Repository-Klassen gekapselt.

Verwendete Repository-Klassen:

- `UserRepository`
- `CategoryRepository`
- `EventRepository`

Die Tabellen werden mit InnoDB erstellt, damit Fremdschlüssel verwendet werden können.

### Geschäftslogik

Die Geschäftslogik liegt in Service-Klassen:

- `AuthService`
- `EventService`

Dort werden zum Beispiel folgende Regeln geprüft:

- Benutzername muss eindeutig sein
- Passwort wird gehasht
- Event-Datum muss in der Zukunft liegen
- Kategorie muss existieren
- maximale Teilnehmerzahl darf nicht überschritten werden
- nur Erstellerinnen und Ersteller dürfen eigene Veranstaltungen bearbeiten oder löschen

### Views

Die Views enthalten HTML mit PHP-Ausgaben. Alle dynamischen Ausgaben werden mit `htmlspecialchars()` escaped.

### Sessions

Der Login-Zustand wird mit PHP-Sessions gespeichert. Dadurch kann der Server Benutzerinnen und Benutzer über mehrere Requests hinweg wiedererkennen.