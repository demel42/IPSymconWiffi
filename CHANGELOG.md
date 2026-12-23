# Versions-Historie

- 2.0.1 @ 23.12.2026 15:35
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - Änderung: Liste der Felder im Formular 5 bis 20 Zeilen hoch (scrollt)
  - Fix: Übersetzung für Modultyp „Wiffi-WZ“ und Hinweis zum Hitzeindex
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen

- 1.15 @ 18.12.2026 11:39
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Änderung: Konfigurationsformular: Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Modul-Informationen als Dialog und auch im Debug
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)
    - Neu: MaskSecrets() zum Ausblenden von Geheimnissen im Debug
    - Neu: GetOAuthState(), CheckOAuthState(), ClearOAuthState()

- 1.14 @ 01.12.2026 08:34
  - Fix: Wechsel des Modul-Typs im Konfigurationsformular aktualisiert die Liste der Variablen sofort (war bisher ohne Funktion)
  - Fix: AirSniffer-mini: Hitzeindex und absoluter Luftdruck wurden nicht berechnet (Hitzeindex führte zu ungültiger Konfiguration)
  - Fix: der Status „falsches Wiffi-Modul“ wird zurückgesetzt, sobald passende Daten empfangen werden
  - Fix: beim Wechsel des Modul-Typs werden alle Variablen des bisherigen Typs entfernt (z. B. blieben „pm2_5“, „IAQ_max“ stehen); selbst angelegte Variablen bleiben unberührt
  - Fix: Laufzeit (Wiffi-WZ) in ganzen Sekunden
  - Fix: das Panel „Optionen“ (Zusatzberechnungen) passt sich beim Wechsel des Modul-Typs im Formular sofort an
  - Fix: robustere Auswertung der empfangenen Daten; Daten werden bei inaktiver bzw. fehlerhaft konfigurierter Instanz ignoriert
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - GetArrayElem() korrigiert
    - GitHub-Action und Submodul .style entfernt

- 1.13 @ 11.05.2026 15:02
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.12 @ 02.01.2025 14:28
  - interne Änderung
  - update submodule CommonStubs

- 1.11 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.10 @ 03.11.2023 11:06
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.9 @ 04.07.2023 14:44
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.8.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.8 @ 05.07.2022 17:00
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert

- 1.7.1 @ 22.06.2022 10:33
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert

- 1.7 @ 29.05.2022 14:47
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts
  - einige Funktionen (GetFormElements, GetFormActions) waren fehlerhafterweise "protected" und nicht "private"
  - interne Funktionen sind nun entweder private oder nur noch via IPS_RequestAction() erreichbar

- 1.6.2 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.6.1 @ 10.05.2022 15:06
  - update submodule CommonStubs

- 1.6 @ 06.05.2022 10:12
  - IPS-Version ist nun minimal 6.0
  - Anzeige der Modul/Bibliotheks-Informationen, Referenzen und Timer
  - Implememtierung einer Update-Logik
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)
  - diverse interne Änderungen

- 1.5 @ 22.03.2021 21:29
  - Unterstützung neue Firmware des "AirSniffer-mini"

- 1.4 @ 16.10.2020 17:27
  - Unterstützung der Sensormodule "AirSniffer" und "AirSniffer-mini" durch [bumaas](https://www.symcon.de/forum/members/3610-bumaas)

- 1.3 @ 12.09.2020 11:40
  - LICENSE.md hinzugefügt
  - lokale Funktionen aus common.php in locale.php verlagert
  - Traits des Moduls haben nun Postfix "Lib"
  - define's durch statische Klassen-Variablen ersetzt

- 1.2 @ 23.04.2020 14:08
  - Fix: Profil Weatherman.pressure ersetzt durch Wiffi.pressure
  - Fix: fehlende Funtion calcHeatIndex() ergänzt

- 1.1 @ 08.01.2020 17:23
  - Fix in ReceiveData()
  - ungenutztes Property 'fields' entfernt
  - bei Wechsel des Modul-Typs bleiben ausgewählte Variablen erhalten

- 1.0 @ 19.12.2019 13:55
  - Initiale Version
