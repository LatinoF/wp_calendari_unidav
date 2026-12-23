# Changelog

## v4.18.9 - 23/12/2026

**Tipo:** Patch

Revisione completa del codice: correzioni, shortcode più robusti e rimozione del codice inutilizzato, senza modifiche al design.

- Salvando un record con il filtro mese attivo, la riga non scompare più dalla tabella.
- I filtri su un gruppo o una sede con apostrofo (ad esempio L'Aquila) restano attivi dopo il ricaricamento della pagina.
- L'esportazione CSV del Registro Attività segue i filtri scelti nella pagina.
- Le note che contengono una barra rovesciata vengono conservate nella bozza dello shortcode.
- Uno shortcode senza parametri non causa più un errore fatale nelle versioni di WordPress precedenti alla 6.5.
- I messaggi delle finestre di salvataggio rimasti in inglese sono ora in italiano.
- Se l'anteprima dello shortcode non può essere aggiornata, compare un messaggio di errore.
- Le pagine pubbliche eseguono due query in meno e gli stili dei calendari vengono inseriti una sola volta per pagina.
- Se GitHub non è raggiungibile, l'area di amministrazione attende 15 minuti prima di richiedere di nuovo il changelog.
- Rimossi codice e stili rimasti dal vecchio editor dei gruppi e dalla vecchia pagina di importazione.

## v4.18.8 - 18/12/2026

**Tipo:** Patch

Scheda Shortcode più veloce con una bozza salvata e font Nunito servito dal plugin invece che da Google Fonts.

- La bozza dello shortcode salvata viene letta dal server già alla prima richiesta, quindi la pagina non si carica più due volte (circa la metà del tempo nei test locali).
- Nunito viene caricato dai file del plugin nelle pagine pubbliche e nelle anteprime di amministrazione; non viene fatta alcuna richiesta a Google.

## v4.18.7 - 18/12/2026

**Tipo:** Patch

L'intestazione delle tabelle database usa ora il colore accent e nel launcher l'ultimo aggiornamento recente compare in grassetto rosso.

- L'intestazione delle tabelle database dell'area di amministrazione era una tonalità più scura dell'accent; ora coincide con l'accent.
- Quando un calendario collegato a una card database è stato aggiornato negli ultimi 15 giorni, la riga "Ultimo aggiornamento" è in grassetto e di colore rosso (#dd2e44).

## v4.18.6 - 18/12/2026

**Tipo:** Patch

Corretto l'hover mancante sui pulsanti "Importa shortcode" e "Azzera".

- La regola di hover generica non veniva applicata a questi due pulsanti; ora hanno lo stesso sfondo tenue e lo stesso bordo accent degli altri pulsanti.

## v4.18.5 - 18/12/2026

**Tipo:** Patch

L'hover dei pulsanti Importa, Azzera e Copia è ora coerente con quello degli altri pulsanti.

- Al passaggio del mouse compaiono lo sfondo tenue e il bordo accent, con la stessa transizione ease in out, al posto del riempimento pieno.

## v4.18.4 - 18/12/2026

**Tipo:** Patch

Effetti di hover per i pulsanti Importa, Azzera e Copia, transizione più fluida dell'anteprima automatica e pulsante Copia con sola icona.

- "Importa shortcode", "Azzera" e il pulsante Copia si riempiono del colore accent al passaggio del mouse, con transizione ease in out.
- Il pulsante Copia è ora un'icona (diventa una spunta dopo la copia).
- Quando l'anteprima si aggiorna, i blocchi dello shortcode e dell'anteprima restano al loro posto e sfumano in dissolvenza (ease in out) invece di sparire e ricomparire, quindi non c'è nessuno spostamento.

## v4.18.3 - 18/12/2026

**Tipo:** Patch

Corretta l'anteprima automatica della scheda Shortcode, che compariva senza gli stili del plugin, ed eliminato il pulsante "Genera anteprima", ormai superfluo.

- Gli stili del plugin ora vengono sempre caricati nella scheda Shortcode: l'anteprima creata in automatico è identica a quella che appare al caricamento della pagina.
- L'anteprima si aggiorna da sola; il pulsante "Genera anteprima" è stato rimosso.

## v4.18.2 - 18/12/2026

**Tipo:** Patch

Il generatore Shortcode ricorda l'ultimo shortcode creato, ha il pulsante di azzeramento e aggiorna l'anteprima in automatico.

- Le ultime impostazioni valide (note comprese) restano salvate nel browser e vengono riaperte quando si torna nella scheda Shortcode.
- "Azzera" le cancella, dopo una conferma.
- Lo shortcode e l'anteprima si aggiornano appena i campi obbligatori sono compilati; "Genera anteprima" resta disponibile.
- Le schede e le sezioni apribili dentro le anteprime ora funzionano anche nell'area di amministrazione (anteprime di Shortcode e Launcher).

## v4.18.1 - 18/12/2026

**Tipo:** Patch

I pulsanti "Importa shortcode" e "Azzera" si spostano dal lato opposto del titolo della sezione, sulla stessa riga.

- Vale per le schede Shortcode e Launcher.

## v4.18.0 - 18/12/2026

**Tipo:** Minore

Gli shortcode già creati si possono incollare nei generatori Shortcode e Launcher per modificarli, e la scheda Launcher ha un pulsante di azzeramento.

- "Importa shortcode" nella scheda Shortcode legge uno shortcode [calendari ...] (note comprese) e lo riapre nel generatore con l'anteprima.
- "Importa shortcode" nella scheda Launcher legge uno shortcode [calendari_aa ...] e sostituisce la bozza attuale con il suo anno e le sue card.
- "Azzera" cancella la bozza del launcher salvata nel browser, dopo una conferma.

## v4.17.3 - 18/12/2026

**Tipo:** Patch

Nella finestra delle card del launcher le due caselle stanno sulla stessa riga, il campo nota è stato eliminato e le card non disponibili mostrano in automatico "NON DISPONIBILE".

- Le card collegate al database mostrano la data di ultimo aggiornamento (o "Presto disponibile" se non ci sono dati); una card segnata come non disponibile mostra "NON DISPONIBILE"; le altre card non mostrano alcun testo.

## v4.17.2 - 18/12/2026

**Tipo:** Patch

Le card del launcher collegate al database hanno il titolo automatico, "non disponibile" è una casella da spuntare invece di un tipo di card e la sezione è un menu a tendina.

- Le card Appelli d'Esame si chiamano "Calendario Esami CdS" (o "Calendario Esami" con il tipo di corso) e le card Sessioni di Laurea "Calendario Sessioni di Laurea"; per questi tipi i campi del titolo sono nascosti.
- "Card non disponibile" è una casella disponibile per ogni tipo; il vecchio tipo "Non disponibile" viene ancora letto dagli shortcode esistenti.
- La sezione è un menu a tendina con "Corsi di Laurea" e "Corsi Post Lauream e Corsi Online".

## v4.17.1 - 18/12/2026

**Tipo:** Patch

Il generatore del launcher passa in una scheda "Launcher" tutta sua, le card si definiscono in una finestra modale con anteprima in tempo reale e i tipi di card collegati al database sono sempre selezionabili.

- I tipi di card Appelli d'Esame e Sessioni di Laurea risultavano disattivati finché non si sceglieva un anno accademico dal 2026/2027 in poi; ora sono sempre disponibili e la regola sull'anno viene verificata al salvataggio della card.
- Ogni card si crea o si modifica in una finestra modale che mostra la card come la renderà la pagina pubblica, aggiornandosi mentre si scrive. Lo shortcode e l'anteprima completa del launcher si aggiornano a ogni modifica, con le date di aggiornamento reali. Il lavoro in corso resta salvato nel browser.
- L'icona segue il tipo di card finché non ne viene scelta una a mano.
- "Sessioni di Laurea" e "Sessione di Laurea" hanno ora l'iniziale maiuscola in tutta l'interfaccia.

## v4.17.0 - 17/12/2026

**Tipo:** Minore

Nuovo shortcode launcher [calendari_aa] che mostra un anno accademico come fisarmonica di sezioni e card con i link ai calendari, con un generatore nella scheda Shortcode.

- Le card possono collegarsi al database degli appelli d'esame (per tipo di corso), al database delle sessioni di laurea, a un link o PDF qualsiasi (anche in una nuova scheda) oppure risultare non disponibili. Le card del database mostrano "Ultimo aggiornamento" in base alla modifica più recente dei record visibili, nel formato data impostato in Formato, e diventano "Presto disponibile" finché il calendario non ha record. Le card collegate al database sono disponibili dall'A.A. 2026/2027.
- Il badge "Corrente" e l'apertura iniziale vanno all'ultimo anno accademico presente nel database già iniziato (l'A.A. va dal 1° agosto al 31 luglio). Un anno solo in anteprima non diventa mai corrente.
- Colori, font e raggio seguono la scheda Formato; le card non disponibili mantengono lo stile in grigio. Le icone sono SVG incorporate, senza richieste esterne.
- L'attributo cards usa blocchi separati da "||" con campi separati da "§".

## v4.16.7 - 17/12/2026

**Tipo:** Patch

Corretta la linea pallida negli angoli arrotondati delle tabelle generate: la cornice è ora disegnata come strato sovrapposto su un contenitore trasparente.

- Causa: lo sfondo del contenitore e l'intestazione ritagliata erano due bordi sfumati sulla stessa curva, e il colore della pagina filtrava tra i due.
- La cornice torna al colore chiaro originale. Verificato a ingrandimento 8x su tutti e quattro gli angoli, nelle viste tabella e schede.
- Sostituisce la cornice del colore dell'intestazione della 4.16.6.

## v4.16.6 - 17/12/2026

**Tipo:** Patch

Corretto l'alone chiaro negli angoli arrotondati delle tabelle generate: la cornice della tabella usa ora il colore dell'intestazione.

- La correzione della 4.16.5 non bastava: il bordo chiaro di 1px restava visibile come linea pallida lungo gli angoli curvi dell'intestazione.
- Bordo e sfondo del contenitore della tabella usano il colore dell'intestazione, così gli angoli sono di un solo colore pieno.

## v4.16.5 - 17/12/2026

**Tipo:** Patch

Corretta una sottile linea bianca tra il bordo e l'intestazione negli angoli arrotondati delle tabelle generate.

- Lo sfondo del contenitore della tabella ha ora lo stesso colore del bordo, quindi il bordo sfumato degli angoli arrotondati non lascia più intravedere il bianco della scheda.

## v4.16.4 - 17/12/2026

**Tipo:** Patch

Nelle etichette di Formato "globale" e "note" sono ora tra parentesi.

- Etichette: ACCENT (GLOBALE), ACCENT (NOTE), FONT WEIGHT (NOTE).

## v4.16.3 - 17/12/2026

**Tipo:** Patch

La scheda Formato è stata riordinata, il peso del font delle note è ora 700 per impostazione predefinita e i pulsanti di reset usano la stessa icona del ripristino nel registro attività.

- Nuovo ordine: ACCENT GLOBALE, ACCENT NOTE, FONT, FONT WEIGHT NOTE, GRANDEZZA FONT TABELLE (REM), FORMATO DATA, BORDER RADIUS.
- L'etichetta "ACCENT" diventa "ACCENT GLOBALE" e "PESO FONT NOTE" diventa "FONT WEIGHT NOTE".
- Il peso predefinito del font delle note passa da 400 a 700 (dove non è stato salvato alcun valore).
- I pulsanti di reset e la conferma di reset usano l'icona arrow-back-up.

## v4.16.2 - 17/12/2026

**Tipo:** Patch

Il pulsante Note si trova ora nella griglia del generatore, subito dopo l'ultimo menu a tendina, e la scheda Formato ha un accent e un peso del font per le note.

- Nuove impostazioni in Formato: "Accent note" (predefinito #E9B949) e "Peso font note" (predefinito 400), ciascuna con pulsante di reset e anteprima in tempo reale.
- Sfondo, bordo e testo delle note sono derivati dall'accent delle note, come per gli altri colori.
- La tabella di esempio nell'anteprima di Formato mostra ora una nota di esempio.

## v4.16.1 - 17/12/2026

**Tipo:** Patch

Le note dello shortcode si modificano ora in una finestra aperta dal pulsante "Note", con note separate per ogni scheda e per ogni gruppo.

- Sostituisce i campi note e il selettore della scheda introdotti nella 4.16.0 (attributo note_scheda rimosso).
- La finestra mostra un campo di testo per la vista a tabella, uno per scheda (Prova scritta, Prova orale) per la vista a schede e una serie per ogni gruppo quando il calendario ha più gruppi. I gruppi sono letti dal calendario selezionato e le note restano salvate cambiando vista.
- L'attributo note contiene tutte le note: blocchi separati da "||", ciascuno nella forma gruppo§scheda=riga|riga. Non usa il carattere ">", che WordPress modifica per gli utenti senza permessi HTML.
- Virgolette, parentesi, "=" e "|" digitati nelle note sono gestiti dal generatore.

## v4.16.0 - 17/12/2026

**Tipo:** Minore

Nuovo campo Note per gli shortcode (mostrate sotto la tabella generata, con scelta della scheda nella vista a schede) e rimozione delle visualizzazioni "Griglia" e "Tabella e griglia".

- Nuovi attributi: note="Nota uno|Nota due" (righe separate da "|") e note_scheda="scritta|orale|entrambe" (solo vista a schede). Il generatore gestisce virgolette, parentesi e barre verticali.
- Le note usano lo stile già esistente delle note di gruppo, per calendari esami e sessioni di laurea.
- Le viste a griglia (view="grid" e view="both") sono rimosse dal generatore e dal calendario: gli shortcode esistenti che le usano mostrano un avviso che invita a rigenerare lo shortcode.
- Rimossi gli stili della griglia non più usati.

## v4.15.15 - 17/12/2026

**Tipo:** Patch

Eliminati i cambiamenti visivi durante il caricamento della pagina di amministrazione: i menu a tendina semplici sono identici a quelli personalizzati e il font Nunito e le icone sono inclusi nel plugin.

- I menu semplici (Shortcode, Formato, moduli di modifica) hanno stessa dimensione, stile del testo, margini e freccia del menu personalizzato che li sostituisce.
- La freccia dei menu non dipende più dal font delle icone.
- Nunito e Tabler Icons non vengono più caricati da Google Fonts e jsDelivr: nessuna richiesta esterna dalla pagina di amministrazione.
- Voce corretta in "Sessioni di Laurea".
- Verificato registrando ogni fotogramma del caricamento della pagina reale, con rete normale e rallentata.

## v4.15.14 - 17/12/2026

**Tipo:** Patch

Annullato lo stile maiuscolo dei menu a tendina della 4.15.13: il testo dei campi resta in minuscolo/maiuscolo normale sia nel menu semplice sia in quello personalizzato, e la voce è ora "Sessioni di Laurea".

- Il testo dei menu personalizzati non eredita più lo stile maiuscolo delle etichette, quindi non cambia caso e non va in overflow durante il caricamento.

## v4.15.13 - 17/12/2026

**Tipo:** Patch

I menu a tendina nativi usano ora lo stesso stile maiuscolo dei menu personalizzati: il testo dei campi non cambia più da minuscolo a maiuscolo durante il caricamento.

- Vale per i campi di selezione in Shortcode, Formato e nei moduli di modifica.

## v4.15.12 - 17/12/2026

**Tipo:** Patch

Rimosso il nascondimento temporaneo dei menu a tendina introdotto nella 4.15.11: i campi tornano visibili durante il caricamento.

- Il nascondimento non risolveva il problema e impediva di osservarlo.

## v4.15.11 - 17/12/2026

**Tipo:** Patch

Al caricamento delle schede (in particolare Shortcode) non compaiono più per un istante i menu a tendina nativi con testo e font diversi.

- I menu nativi restano nascosti, con l’altezza già riservata, finché non vengono sostituiti dai menu personalizzati.
- Se lo script non parte, i menu diventano comunque visibili dopo 2 secondi.

## v4.15.10 - 17/12/2026

**Tipo:** Patch

Nella pagina Calendari non compaiono più gli avvisi di altri plugin e temi tra il titolo e le schede.

- Gli avvisi di amministrazione vengono nascosti solo nella schermata Calendari; nelle altre pagine di WordPress restano visibili.
- Gli avvisi inseriti da script dopo il caricamento vengono nascosti anche tramite CSS.

## v4.15.9 - 17/12/2026

**Tipo:** Patch

Nei selettori di data i pallini di apertura e chiusura prenotazioni sono ora entrambi arancioni.

- Il tooltip al passaggio del mouse continua a indicare quale data è.

## v4.15.8 - 17/12/2026

**Tipo:** Patch

Nei selettori di data dell’appello compaiono anche le altre date dello stesso record, segnate da pallini colorati con tooltip; la legenda è stata rimossa.

- Colori: rosso data esame, verde apertura prenotazioni, arancione chiusura prenotazioni, viola consegna PW.
- Se più date cadono nello stesso giorno compaiono più pallini e il tooltip elenca tutte le etichette.

## v4.15.7 - 17/12/2026

**Tipo:** Patch

Nei campi data si può scrivere o incollare la data; il selettore si apre solo con il pulsante calendario e mostra con un pallino rosso la data d’esame.

- Formati accettati: GG/MM/AAAA, GG-MM-AAAA, GG.MM.AAAA, AAAA-MM-GG e “12 dicembre 2026”; una data non valida ripristina il valore precedente.
- Nel selettore di apertura prenotazioni, chiusura prenotazioni e consegna PW la data d’esame, se presente, è segnata da un pallino rosso con legenda; se il campo è vuoto il selettore si apre sul mese dell’esame.
- Etichette e segnaposto dei selettori ora sono in italiano.

## v4.15.6 - 16/12/2026

**Tipo:** Patch

Il link a LatinoF si apre in una nuova scheda anche dalla finestra dei dettagli del plugin.

- Lo script del link autore ora viene eseguito anche all’interno della finestra dei dettagli.

## v4.15.5 - 16/12/2026

**Tipo:** Patch

Il changelog della nuova versione compare accanto ad “Aggiorna ora” e nella finestra dei dettagli; il link a LatinoF si apre in una nuova scheda.

- Il changelog della versione disponibile viene letto da GitHub e mostrato nell’avviso di aggiornamento.

## v4.15.4 - 16/12/2026

**Tipo:** Patch

Scambiate le schede Registro Attività e Data; il link dell’autore punta a LinkedIn e “Visualizza dettagli” mostra il changelog in italiano.

- Aggiunto il file CHANGELOG-IT.md, usato dalla finestra dei dettagli del plugin.

## v4.15.3 - 16/12/2026

**Tipo:** Patch

Usa la finestra di conferma standard per i ripristini del registro, rinomina la scheda in "Registro Attività" e aggiunge un pulsante "Svuota registro".

- Svuotando il registro si apre una finestra per conservare le ultime 24 ore, 1 settimana o 1 mese; le voci più vecchie vengono eliminate e lo svuotamento viene registrato.

## v4.15.2 - 16/12/2026

**Tipo:** Patch

Aggiunge un pulsante di ripristino accanto alle voci del registro attività per annullare modifiche, creazioni, eliminazioni e cambi di visibilità.

- Il ripristino riporta i valori precedenti, elimina un record creato o ricrea un record eliminato; ogni voce può essere ripristinata una sola volta.
- Ogni ripristino viene registrato come nuova voce "Ripristino". Importazioni, esportazioni e svuotamenti del database non possono essere ripristinati.
- La tabella del registro ottiene le colonne revert_data e reverted_at (schema 1.1.0).

## v4.15.1 - 16/12/2026

**Tipo:** Patch

Registra nel registro attività gli eventi di esportazione (esami, sessioni di laurea e registro attività).

- Nuova azione "Esportazione"; il formato (CSV/XLSX) viene salvato nella voce.

## v4.15.0 - 16/12/2026

**Tipo:** Minore

Aggiunge un registro attività con una scheda amministrazione "Registro", filtri ed esportazione CSV.

- Registra creazione, modifica, eliminazione e cambi di visibilità di esami e sessioni di laurea, importazioni CSV/XLSX e svuotamenti del database, con utente e valori precedenti/nuovi.
- Le voci vengono conservate a tempo indeterminato; non viene salvato alcun indirizzo IP.

## v4.14.18 - 16/12/2026

**Tipo:** Patch

Sposta la colonna della data d'esame dopo la chiusura delle prenotazioni nella vista del database esami.

- L'ordine delle colonne è ora Mese, Apertura prenotazioni, Chiusura prenotazioni, Data esame; anche il menu Vista segue lo stesso ordine.

## v4.14.17 - 16/12/2026

**Tipo:** Patch

Elimina il breve lampeggio delle colonne nascoste al ricaricamento delle viste del database.

- La visibilità salvata delle colonne viene ora applicata durante il rendering della pagina, prima che la tabella sia mostrata.

## v4.14.16 - 16/12/2026

**Tipo:** Patch

Aggiunge un'icona a "Mostra tutte" nel menu colonne e uniforma l'effetto hover a quello delle altre voci del menu.

- "Mostra tutte" ora usa lo stesso stile arrotondato e lo stesso hover delle righe delle colonne.

## v4.14.15 - 16/12/2026

**Tipo:** Patch

Usa vere caselle di controllo nel menu di visibilità delle colonne; l'icona dell'occhio resta solo sul pulsante Vista.

- Le caselle sono disegnate con dimensioni fisse, così gli stili degli input del tema non possono deformarle.

## v4.14.14 - 16/12/2026

**Tipo:** Patch

Usa un'icona a forma di occhio e un menu in stile dropdown per la visibilità delle colonne, e la aggiunge alla vista del database delle sessioni di laurea.

- Le voci del menu colonne ora sono interruttori occhio/occhio barrato invece delle caselle di controllo.
- Il pulsante Vista è disponibile sia nel database esami sia in quello delle sessioni di laurea, e ognuno ricorda la propria scelta.

## v4.14.13 - 16/12/2026

**Tipo:** Patch

Rende il pulsante della vista colonne solo con icona, lo posiziona a destra del pulsante di cancellazione filtri e lo adatta allo stile del menu a discesa dell'amministrazione.

- Il menu Vista ora usa lo stesso pannello e lo stesso stile delle opzioni dei menu a discesa dei filtri.

## v4.14.12 - 16/12/2026

**Tipo:** Patch

Aggiunte le colonne delle date di apertura/chiusura prenotazioni e un menu "Vista" per la visibilità delle colonne nella vista database degli esami.

- Nuove colonne: Apertura prenotazioni e Chiusura prenotazioni.
- Il pulsante "Vista" permette agli amministratori di scegliere le colonne visibili; la scelta viene memorizzata nel browser e si applica anche alle righe caricate in seguito.

## v4.14.11 - 04/12/2026

**Tipo:** Patch

Corretti spaziatura/allineamento delle tabelle dello shortcode e interpretazione delle date nell'importazione delle lauree.

- Sovrascritti i margini esterni delle tabelle che creavano troppo spazio sotto l'ultima riga.
- Centrate verticalmente le celle delle tabelle dello shortcode rispetto agli stili dei temi di terze parti.
- Accettati i formati comuni con anno iniziale, con punti e con data e ora per l'importazione delle sessioni di laurea.

## v4.14.10 - 04/12/2026

**Tipo:** Patch

Corretta la nullabilità delle colonne delle date di prenotazione, che poteva impedire l'importazione dei CSV.

- Rilevate e convertite le vecchie colonne delle date di prenotazione non nullable prima di importare i record.
- Continua a essere segnalato l'errore del database sottostante se l'upsert di un'importazione fallisce.

## v4.14.9 - 04/12/2026

**Tipo:** Patch

Rafforzati i controlli sullo schema del database ed esposto l'errore sottostante del database nell'importazione degli esami.

- Rieseguita l'installazione dello schema se mancano colonne richieste degli esami, anche quando la versione dello schema salvata sembra aggiornata.
- Incluso un dettaglio sanificato dell'errore del database quando l'upsert di un'importazione fallisce.

## v4.14.8 - 04/12/2026

**Tipo:** Patch

Corretti gli upsert nell'importazione degli esami e accettata l'etichetta di tipo `Scritto`.

- Associata la data corrente nel confronto dell'upsert invece di usare l'espressione `CURRENT_DATE`, che dipende dal database.
- Normalizzato `Scritto` in `Scritta`, consentendo al file di esami fornito di convalidare tutte le righe.

## v4.14.7 - 04/12/2026

**Tipo:** Patch

Grassetto per le note straordinarie dei singoli esami mostrate sotto le tabelle del calendario.

- Applicato il grassetto agli elementi dell'elenco delle note straordinarie, mantenendone la numerazione.

## v4.14.6 - 04/12/2026

**Tipo:** Patch

Aggiunta un'icona a forma di occhio al pulsante Generate Preview del generatore di shortcode.

- Allineato al trattamento con icona ed etichetta dell'azione di anteprima di Format.

## v4.14.5 - 04/12/2026

**Tipo:** Patch

Riordinati i filtri del database e uniformato il loro sfondo ai controlli di Format.

- Mese posizionato subito dopo Anno accademico.
- Usato il colore di superficie dei controlli di Format per i pulsanti dei filtri del database.

## v4.14.4 - 04/12/2026

**Tipo:** Patch

Aggiunto un filtro del database per il tipo di appello.

- Filtro Tipo appello posizionato dopo Tipo prova.
- Il filtro viene applicato alle query del database, ai conteggi dei risultati e al ripristino dei filtri dopo il salvataggio nell'editor.

## v4.14.3 - 04/12/2026

**Tipo:** Patch

Raggruppati i campi del tipo di appello e delle note straordinarie ed esposto il tipo di appello nel database degli esami.

- Tipo appello e il relativo campo note sono ora affiancati, prima di Sede, nell'editor degli esami.
- Aggiunta una colonna Tipo appello tra Tipo prova e Sede nella tabella del database.

## v4.14.2 - 04/12/2026

**Tipo:** Patch

Corretto il flusso degli esami straordinari: il tipo di appello e il gruppo CLIL ora sono indipendenti.

- Salva `Ordinario` o `Straordinario` per ogni esame, migra i valori di gruppo precedenti e mantiene `CLIL` come gruppo separato.
- Filtra gli shortcode straordinari in base al tipo di appello, mostrando tabelle separate non CLIL e CLIL solo quando esistono dei record.
- Modifica una nota per ogni esame nella finestra del database; mostra riferimenti progressivi in apice e un elenco numerato dopo ogni tabella.
- Usa il titolo `Appelli straordinari` per i calendari straordinari.
- Include tipo di appello e note nell'importazione/esportazione del database.

## v4.14.1 - 03/12/2026

**Tipo:** Patch

Corrette le note degli esami straordinari, ora salvate per ogni esame nel database.

- Aggiunta una nota modificabile nel database per ogni esame `STRAORDINARIO` o `STRAORDINARIO CLIL`.
- Numera le note non vuote secondo l'ordine della tabella, con riferimenti in apice e un elenco delle note sotto la tabella.
- Sostituisce il titolo standard corso/anno con `Appelli straordinari`.

## v4.14.0 - 03/12/2026

**Tipo:** Minore

Aggiunto il supporto, solo tramite shortcode, per i calendari degli esami straordinari.

- Aggiunte al generatore di shortcode le opzioni ordinario, straordinario e straordinario CLIL, associate ai gruppi del database `STRAORDINARIO` e `STRAORDINARIO CLIL`.
- Per impostazione predefinita, i record straordinari non compaiono nei calendari ordinari degli shortcode.
- Aggiunta una nota facoltativa gestita dallo shortcode, mostrata dopo ogni tabella degli esami straordinari; le note non vengono salvate nel database.

## v4.13.7 - 02/12/2026

**Tipo:** Patch

Bilanciata la spaziatura tra le schede con il margine esterno del navigatore.

- Impostato a 4px lo spazio tra le schede, in linea con il padding interno di 4px del navigatore.

## v4.13.6 - 02/12/2026

**Tipo:** Patch

Evitato che la larghezza delle schede cambi quando cambia la scheda attiva.

- Mantiene lo stesso spessore del carattere nelle schede attive e inattive, così la selezione non ridimensiona le voci di navigazione.

## v4.13.5 - 02/12/2026

**Tipo:** Patch

Rimosso l'anello di focus blu dal navigatore a schede e ridotta la spaziatura del contenuto.

- Nasconde il contorno e l'ombra di focus del browser/admin senza modificare le dimensioni delle schede.
- Ridotto a 0.75rem lo spazio sotto il navigatore.

## v4.13.4 - 02/12/2026

**Tipo:** Patch

Corretta la spaziatura all'interno e sotto il navigatore a schede segmentato.

- Aggiunta separazione tra le voci di navigazione adiacenti.
- Allineato lo spazio sotto il navigatore alla spaziatura già usata per le card.

## v4.13.3 - 02/12/2026

**Tipo:** Patch

Allineato lo stile delle schede segmentate ai controlli esistenti dell'amministrazione.

- Adottati il raggio di 8px dei controlli e l'effetto hover morbido già in uso.
- Rimosso l'anello di focus aggiuntivo specifico delle schede.

## v4.13.2 - 02/12/2026

**Tipo:** Patch

Ridisegnata la navigazione dell'amministrazione come barra a schede segmentata e compatta.

- Aggiunte icone Tabler e uno stato attivo ben visibile, mantenendo i link di navigazione esistenti.
- Consente lo scorrimento orizzontale su schermi stretti senza causare overflow a livello di pagina.

## v4.13.1 - 02/12/2026

**Tipo:** Patch

Anteprima del calendario generato separata e aggiornata in tempo reale al variare delle impostazioni di Formato.

- Mostra il calendario generato in una card dedicata, separata dai controlli di Formato.
- Aggiorna colori di accento, raggio dei bordi, font, dimensione del testo della tabella e formato delle date senza rigenerare né salvare.
- Riflette nell'anteprima le modifiche in bozza del selettore del colore di accento.

## v4.13.0 - 02/12/2026

**Tipo:** Minore

Sostituita l'anteprima statica del Formato con un'anteprima su richiesta dell'ultimo calendario CDS.

- Ripristinato il layout originale delle impostazioni Formato e posizionato Generate Preview di fronte a Save Settings.
- Il calendario generato viene mostrato sotto le impostazioni, con tutti i record CDS visibili dell'anno accademico più recente che contiene record CDS.
- Il messaggio di conferma del Reset resta nella posizione condivisa del toast in alto a destra.

## v4.12.1 - 02/12/2026

**Tipo:** Patch

I messaggi di successo del Reset del Formato vengono mostrati come toast in alto a destra.

- Sostituito lo stato di reset in linea con lo stile condiviso di toast chiudibile usato nel resto dell'area di amministrazione.
- Gli errori di reset restano visibili nella finestra di conferma.

## v4.12.0 - 02/12/2026

**Tipo:** Minore

Aggiunta un'anteprima dello stile in tempo reale alla pagina delle impostazioni Formato.

- L'anteprima mostra colore principale, raggio dei bordi, font, dimensione del font della tabella e formato della data mentre si modificano le impostazioni.
- Riutilizzato il foglio di stile del calendario front-end, così l'anteprima riflette l'aspetto reale del calendario.
- L'anteprima è responsive: affianca i controlli sugli schermi larghi e si posiziona sotto di essi su quelli stretti.

## v4.11.15 - 02/12/2026

**Tipo:** Patch

Corretto l'overflow orizzontale della scheda Dati causato dal campo file nascosto.

- Vincolato il campo file posizionato in modo assoluto, così la regola di larghezza dei controlli Formato non può estenderlo fino alla larghezza della viewport.
- Il campo nascosto resta posizionato all'interno del proprio selettore di cartella.

## v4.11.14 - 02/12/2026

**Tipo:** Patch

Evitato l'overflow orizzontale nella scheda Dati quando lo spazio disponibile è ridotto.

- Le etichette delle azioni di esportazione ora vanno a capo e le schede database affiancate si dispongono su una colonna prima che i controlli risultino troppo stretti.
- Vincolati la griglia della pagina Dati e le schede interne alla larghezza disponibile.

## v4.11.13 - 02/12/2026

**Tipo:** Patch

Corretta la gestione dell'azione del modulo di importazione dei corsi di laurea.

- Il gestore delle azioni di amministrazione ora riconosce il campo del modulo `calendari_degree_import`, così i file di laurea inviati raggiungono l'importatore.

## v4.11.12 - 02/12/2026

**Tipo:** Patch

Le conferme di eliminazione nella pagina Dati ora corrispondono alla finestra di Reset del Formato.

- Riutilizzati dimensioni, spaziatura, titolo e disposizione delle azioni della finestra di Reset, con il campo obbligatorio `CANCELLA`.
- Usate le descrizioni di conferma specifiche per ciascun database, esattamente come richiesto.

## v4.11.11 - 02/12/2026

**Tipo:** Patch

Applicata l'esatta palette di colori richiesta per la Zona pericolosa.

- Impostati sfondo della sezione, bordo, titolo/icona, pulsanti di azione e stato hover con i valori esadecimali forniti.
- La stessa palette è applicata al pulsante di eliminazione nella finestra modale.

## v4.11.10 - 02/12/2026

**Tipo:** Patch

Allineati spaziatura, testo, campo file e stati dei pulsanti delle schede Dati ai controlli del Formato.

- Rimossa la distribuzione verticale eccessiva nelle schede database e allineata la spaziatura a quella dei controlli Formato.
- Il campo del nome file ora è un controllo bianco con angoli arrotondati e il colore del testo corretto.
- Aggiunto un feedback visibile all'hover e al focus sul selettore di cartella e mantenuta la separazione tra icona e testo su Importa.

## v4.11.9 - 02/12/2026

**Tipo:** Patch

Allineati i controlli della pagina Dati e la Zona pericolosa allo stile richiesto del Formato.

- Aggiunto un titolo Dati ben visibile nella scheda principale della pagina, che contiene tutte e tre le schede.
- Usati titoli e controlli compatti in stile Formato per entrambe le schede database.
- Importa e il selettore di cartella hanno ora uno stile chiaro con bordo e un'icona di caricamento distanziata.
- La Zona pericolosa resta rosso tenue, con accenti rossi compatti e azioni di dimensione standard.

## v4.11.8 - 02/12/2026

**Tipo:** Patch

Mantiene rossi i pulsanti della Danger Zone rispetto agli stili globali dei pulsanti di amministrazione.

- Aumenta la specificità dei selettori della Danger Zone in modo che i suoi pulsanti restino rossi invece di ereditare lo stile blu globale dei pulsanti.
- Applica lo stesso stile rosso al pulsante di eliminazione nella finestra modale.

## v4.11.7 - 02/12/2026

**Tipo:** Patch

Racchiude tutte le sezioni della scheda Data in un'unica card di pagina e applica lo stile richiesto per la Danger Zone.

- Inserisce le due card dei database in stile Format e la card Danger Zone all'interno di un'unica card principale della pagina Data.
- Usa per la Danger Zone uno sfondo rosso tenue con bordi, titolo, icone e azioni in rosso.
- Mantiene il selettore cartelle con sola icona, il campo del nome file, le etichette delle azioni in italiano e la conferma esatta `CANCELLA`.

## v4.11.6 - 02/12/2026

**Tipo:** Patch

Rifinisce le card, i controlli e la conferma di eliminazione della pagina Data come richiesto.

- Usa una card in stile Format per ciascun database, con icona della cartella, campo del nome file, azione di importazione, download del modello ed esportazioni CSV/XLSX.
- Mantiene in italiano tutti i controlli della pagina Data, tranne Database e Danger Zone.
- Richiede il testo di conferma esatto `CANCELLA` prima di eliminare i record.

## v4.11.5 - 02/12/2026

**Tipo:** Patch

Ricostruisce la pagina Data attorno a una card coerente per ciascun database.

- Imposta l'etichetta della scheda su Data e raggruppa i controlli Importa, Scarica modello ed Esporta in ogni card del database.
- Aggiunge un selettore cartelle con sola icona, un campo nome file in sola lettura e azioni CSV/XLSX allineate.
- Replica lo stile della card Format e richiede il testo esatto `CANCELLA` per le azioni distruttive.

## v4.11.4 - 02/12/2026

**Tipo:** Patch

Uniforma i pannelli degli strumenti della pagina DATA allo stile delle card di amministrazione esistenti.

- Sostituisce i separatori orizzontali con pannelli coerenti e leggermente riempiti.
- Allinea spaziatura, margini interni e controlli tra Importazione ed Esportazione.

## v4.11.3 - 02/12/2026

**Tipo:** Patch

Corregge la gerarchia della pagina DATA e allinea le card affiancate.

- Dispone Importazione ed Esportazione in colonne di uguale larghezza e altezza.
- Sposta la Danger Zone sotto di esse e dispone le sue azioni come una coppia coerente.

## v4.11.2 - 01/12/2026

**Tipo:** Patch

Corregge la creazione del file temporaneo per l'esportazione XLSX nelle normali richieste di amministrazione di WordPress.

- Usa la funzione nativa di PHP `tempnam()` invece di una funzione di supporto di WordPress non caricata.

## v4.11.1 - 01/12/2026

**Tipo:** Patch

Rende il rilevamento esatto dei duplicati delle sedi di laurea compatibile con SQLite e MySQL.

- Confronta i valori delle sedi byte per byte usando `HEX()`, così le varianti maiuscole/minuscole restano distinte nei motori di database supportati.

## v4.11.0 - 01/12/2026

**Tipo:** Minore

Completa il ridisegno della pagina DATA con colonne separate per importazione, esportazione e Danger Zone.

- Aggiunge controlli di importazione e modelli CSV separati per esami e lauree.
- Aggiunge l'importazione delle lauree, saltando i duplicati esatti per AA_ID, DATA e SEDE.
- Esporta entrambi i database in file CSV e XLSX compatibili con l'importazione.
- Richiede una conferma tramite finestra modale con il testo esatto `CONFERMO` prima di svuotare uno dei due database.
- Aggiunge selettori di file personalizzati e un layout della pagina DATA a tre colonne e responsive.

## v4.10.0 - 01/12/2026

**Tipo:** Minore

Riorganizza la pagina DATA e aggiunge le azioni di esportazione e svuotamento dei database.

- Sostituisce la scheda Importazione con una pagina DATA compatta contenente Importazione/Esportazione e una Danger Zone.
- Esporta i record di esami e lauree come file CSV in streaming.
- Aggiunge azioni confermate e protette da nonce per svuotare ciascun database senza eliminarne la tabella.
- Rimuove i paragrafi di istruzioni per l'importazione e mantiene solo i controlli essenziali.

## v4.9.4 - 01/12/2026

**Tipo:** Patch

Rimosso lo spazio verticale in eccesso dalle schede delle impostazioni Format.

- Rimossa l'altezza minima fissa dalle schede delle impostazioni Format, mantenendo il padding.

## v4.9.3 - 01/12/2026

**Tipo:** Patch

Mostrato il cursore a puntatore sul controllo del colore Accent.

- Aggiunto `cursor: pointer` al trigger del colore Accent.

## v4.9.2 - 01/12/2026

**Tipo:** Patch

Chiarita l'impostazione della dimensione del font delle tabelle e rimosso il separatore della sezione di salvataggio.

- Rinominata l'impostazione Format in GRANDEZZA FONT TABELLE (REM).
- Rimossa la linea divisoria sopra il pulsante Salva, mantenendone la spaziatura.

## v4.9.1 - 01/12/2026

**Tipo:** Patch

Impostati la lingua e l'ordine richiesti per i controlli Format.

- Mantenute in inglese le etichette Accent, Border Radius e Font.
- Chiamata la nuova impostazione Grandezza testo tabelle e ordinati i controlli come richiesto.

## v4.9.0 - 01/12/2026

**Tipo:** Minore

Aggiunta un'impostazione Format per la dimensione del testo del corpo delle tabelle.

- Aggiunto un controllo della dimensione del font in rem, ripristinabile, per tutte le celle del corpo delle tabelle, con valore predefinito 0.95rem.
- Applicata l'impostazione in modo uniforme alle celle di mese, tipo di esame, prenotazione, scadenza, data e sede.

## v4.8.16 - 01/12/2026

**Tipo:** Patch

Allineata la dimensione del font dell'etichetta del tipo di esame a quella dell'etichetta del mese.

- Aumentata la dimensione del font della cella del tipo di esame da `.75rem` a `.95rem`, come la cella del mese.

## v4.8.15 - 01/12/2026

**Tipo:** Patch

Allineato il colore dell'etichetta del tipo di esame a quello del testo della tabella e messa in evidenza.

- Usato il colore del testo condiviso della tabella per la cella del tipo di esame, con l'etichetta in grassetto.

## v4.8.14 - 01/12/2026

**Tipo:** Patch

Ripristinata l'attivazione dopo aggiornamenti singoli e multipli quando WordPress cambia il percorso del plugin.

- Tracciato il risultato di installazione riuscita per ogni plugin, così gli aggiornamenti multipli non dipendono dall'ultimo risultato dell'upgrader.
- Migrata l'attivazione dal percorso precedente all'aggiornamento al percorso canonico verificato del plugin.
- Registrato nel log il fallimento della riattivazione dopo un'installazione riuscita.

## v4.8.13 - 01/12/2026

**Tipo:** Patch

Ripristinato il percorso canonico del plugin dopo aggiornamenti riusciti e segnalati i fallimenti di attivazione.

- Ricavato il percorso del plugin installato dal risultato dell'upgrader di WordPress completato, senza presumere che il percorso precedente all'aggiornamento esista ancora.
- Richiesti il file canonico `calendari/calendari.php` e l'intestazione del plugin Calendari prima di ripristinare l'attivazione.
- Registrati nel log i fallimenti della riattivazione di recupero, invece di lasciare silenziosamente il plugin disattivato.

## v4.8.12 - 01/12/2026

**Tipo:** Patch

Completato il rafforzamento di importazione e aggiornamenti, spostate le modifiche di stato su POST e rimosso il codice obsoleto.

- Lettura in streaming delle righe CSV/XLSX, colonne non riconosciute ignorate, XML non sicuro rifiutato e analisi del foglio di lavoro limitata dalla memoria disponibile, senza limiti applicativi di colonne o righe.
- Validati gli URL delle release GitHub e i digest SHA-256 prima degli aggiornamenti automatici; versioni dello schema separate da quelle del plugin.
- Usate azioni POST protette da nonce, eliminati i file caricati, rimosso il codice inutilizzato e ripristinato il download del CSV di esempio.
- Limitate le date dei fogli di calcolo ed evitata la concatenazione di righe che consuma molta memoria.

## v4.8.11 - 30/11/2026

**Tipo:** Patch

Rafforzata la sicurezza di importazioni e aggiornamenti del plugin, spostate le modifiche di stato su POST e rimosso il codice inutilizzato.

- Lettura in streaming delle righe CSV/XLSX, colonne non riconosciute ignorate, analisi XML limitata in base alle risorse disponibili e coordinate di foglio di calcolo non valide rifiutate.
- Convalida degli URL degli asset di aggiornamento GitHub e verifica dello SHA-256 prima che WordPress installi un pacchetto.
- Usata una versione dello schema del database dedicata per evitare di rieseguire le migrazioni a ogni patch del plugin.
- Sostituite le azioni GET che modificano lo stato con moduli POST protetti da nonce.
- Rimossi helper e stili inutilizzati e ripristinato il download del CSV di esempio mancante.

## v4.8.10 - 30/11/2026

**Tipo:** Patch

Barra di anteprima dell'accento resa più compatta e valore esadecimale mantenuto come semplice testo modificabile.

- Ridotta la barra di anteprima nella modale all'altezza standard dei campi e rimossi sfondo e bordo separati dell'input esadecimale.
- Aggiunto il cursore a puntatore sui colori predefiniti, senza movimento al passaggio del mouse.

## v4.8.9 - 30/11/2026

**Tipo:** Patch

Le modifiche al colore di accento restano nell'anteprima della modale fino al salvataggio e il movimento dei colori predefiniti al passaggio del mouse è stato rimosso.

- Il campione del campo accento resta invariato durante la modifica; la bozza viene applicata solo con il salvataggio dalla modale.
- Il colore in bozza è mostrato in una barra di anteprima arrotondata con testo esadecimale bianco, centrato e modificabile.
- Rimosse tutte le trasformazioni al passaggio del mouse sui colori predefiniti, mantenendo il colore di ciascuno.

## v4.8.8 - 30/11/2026

**Tipo:** Patch

Ripristinata la terminologia richiesta nelle impostazioni e perfezionati i controlli del selettore colore.

- Le etichette “Border Radius”, “Accent” e “Reset” restano invariate.
- Rimossa l'istruzione aggiuntiva del selettore, campioni predefiniti resi quadrati con effetto al passaggio del mouse che preserva il colore e maniglia della tonalità resa più stretta.
- Conferma di reset e interfaccia del selettore localizzate in italiano e layout dei pulsanti semplificato.

## v4.8.7 - 30/11/2026

**Tipo:** Patch

Perfezionate le finestre di dialogo delle impostazioni in italiano e i controlli del selettore di colore di accento personalizzato.

- Colori predefiniti spostati sopra lo spettro dei colori, bordi dello spettro corretti e selettore della tonalità reso più alto e rettangolare.
- Rimosso il controllo di chiusura ridondante, aggiunte icone ai pulsanti di salvataggio e annullamento e localizzate in italiano le finestre del selettore e del reset.
- Migliorati gli sfondi dei pulsanti di reset e il feedback al passaggio del mouse.

## v4.8.6 - 30/11/2026

**Tipo:** Patch

Ripristinato l'aspetto originale del campo accento e il selettore di colore personalizzato si apre in una modale.

- Mantenuto il campo accento a campione a tutta larghezza, modificando solo il raggio degli angoli del campione.
- La selezione del colore personalizzato è presentata in una modale con Applica/Annulla.

## v4.8.5 - 30/11/2026

**Tipo:** Patch

Aggiunti reset delle impostazioni confermati e sul posto e un selettore di colore di accento personalizzato.

- I reset vengono confermati in una modale accessibile e aggiornano solo l'impostazione selezionata tramite AJAX.
- Sostituito l'input nativo dell'accento con un selettore personalizzato con tonalità, saturazione, luminosità, colori predefiniti ed esadecimale.

## v4.8.4 - 30/11/2026

**Tipo:** Patch

Allineati i pulsanti di reset di Format e il controllo del colore di accento alle dimensioni standard dei campi.

- Pulsanti di reset resi quadrati e della stessa altezza dei controlli del modulo, allineati alla riga dell'input.
- Il selettore del colore di accento ha ora le stesse dimensioni a tutta larghezza degli altri campi.

## v4.8.3 - 30/11/2026

**Tipo:** Patch

Riorganizzata la scheda di impostazioni Format e migliorati i controlli di reset, salvataggio e font.

- I controlli di Format sono disposti in una griglia responsive coerente.
- Sostituiti i pulsanti di reset testuali con controlli accessibili solo icona e aggiunta un'icona a Save Settings.
- Aggiunta un'opzione di ereditarietà e le famiglie di font più comuni.

## v4.8.2 - 30/11/2026

**Tipo:** Patch

Corretta la struttura del pacchetto di aggiornamento della v4.8.1 ed evitati i tentativi di attivazione quando il file del plugin è mancante.

- Inclusa nello ZIP di aggiornamento una voce esplicita per la cartella radice `calendari/`, così WordPress installa i file nel percorso del plugin previsto.
- Verificato che l'aggiornamento sia riuscito e che il file del plugin esista prima di ripristinare l'attivazione.

## v4.8.1 - 30/11/2026

**Tipo:** Patch

Garantito che nella sezione Crea Shortcode resti aperto un solo menu a tendina personalizzato alla volta.

- Chiude il menu a tendina personalizzato attualmente aperto quando se ne apre un altro.

## v4.8.0 - 27/11/2026

**Tipo:** Minore

Mese e anno ora vengono mostrati insieme in entrambi i filtri per mese del database.

- Le opzioni del filtro mese ora sono valori mese-anno in ordine cronologico, ad esempio “Novembre 2026”.
- I record di esami e sessioni di laurea vengono filtrati in base al mese e all’anno selezionati.
- Il testo predefinito del filtro per anno accademico è stato rinominato in “Tutti gli Anni Accademici”.

## v4.7.3 - 27/11/2026

**Tipo:** Patch

Etichette più chiare per anno accademico e data della sessione nelle finestre di amministrazione.

- Il campo dell’anno accademico è ora etichettato “ANNO ACCADEMICO (ID)” in entrambe le finestre.
- L’etichetta del campo data della sessione di laurea è stata abbreviata in “DATA”.

## v4.7.2 - 27/11/2026

**Tipo:** Patch

Uniformate in italiano maiuscolo le etichette dei campi nelle finestre di aggiunta e modifica.

- Le etichette tecniche in stile importazione sono state sostituite con etichette italiane naturali, senza trattini bassi.
- Le scelte di corso e tipo di esame nella finestra dell’esame sono ora in maiuscolo.

## v4.7.1 - 27/11/2026

**Tipo:** Patch

Aumentata la dimensione dell’icona del calendario nel pulsante del selettore data personalizzato.

- Mantenuta l’area cliccabile di 40px e centrata l’icona Tabler più grande.

## v4.7.0 - 27/11/2026

**Tipo:** Minore

I menu a tendina dell’amministrazione ora hanno lo stile di popover, coerente con il selettore data personalizzato.

- I menu select nativi sono sostituiti da pannelli di opzioni flottanti con angoli arrotondati in tutta l’interfaccia di amministrazione.
- Mantenuti i valori dei select nativi, gli stati disabilitati, le opzioni dinamiche e l’interazione da tastiera.

## v4.6.3 - 27/11/2026

**Tipo:** Patch

Rifiniti gli stati hover e i cursori del selettore data.

- Mostra il cursore a puntatore sulla navigazione del calendario, sulle celle dei giorni e sulle azioni a piè di pagina.
- Gli sfondi hover di Rimuovi e Annulla ora hanno angoli arrotondati, come gli altri controlli del plugin.

## v4.6.2 - 27/11/2026

**Tipo:** Patch

Azioni del selettore data personalizzato rese più chiare.

- L’azione ambigua di cancellazione è sostituita da “Rimuovi” con un’icona cestino Tabler.
- Aggiunto “Annulla” con un’icona X Tabler per chiudere il calendario senza modificare la data selezionata.

## v4.6.1 - 27/11/2026

**Tipo:** Patch

Il selettore data personalizzato resta sopra la finestra modale senza alterarne il layout.

- Il calendario viene mostrato nel livello superiore del browser, così non viene ritagliato dalla finestra né ne modifica il layout.

## v4.6.0 - 27/11/2026

**Tipo:** Minore

Aggiunto un selettore data personalizzato e riutilizzata l’impostazione di nascondere esistente per le date di prenotazione mancanti.

- I controlli data nativi delle finestre modali sono sostituiti da un calendario con stile personalizzato e localizzato, che mantiene i valori in formato ISO.
- Le date di apertura e chiusura sono facoltative; il flag di nascondimento delle prenotazioni esistente viene impostato automaticamente quando manca una delle due date in importazioni o salvataggi.
- Il flag di nascondimento viene salvato e `DA DEFINIRE` viene mostrato solo quando il flag è attivo.

## v4.5.0 - 27/11/2026

**Tipo:** Minore

Le date di apertura e chiusura delle prenotazioni sono ora facoltative.

- Consentite date di prenotazione vuote nel modale di amministrazione e nelle importazioni CSV/XLSX, salvate come NULL.
- Nei calendari pubblici viene mostrato `DA DEFINIRE` quando manca una delle due date di prenotazione.
- Le vecchie date a zero vengono convertite in NULL durante l'aggiornamento del database.

## v4.4.0 - 27/11/2026

**Tipo:** Minore

Assegnazione automatica del gruppo CLIL ai record d'esame con scadenza Project Work quando non è indicato alcun gruppo.

- Il valore predefinito CLIL viene applicato durante le importazioni e i salvataggi nel database.
- Nel modale dell'esame il gruppo viene precompilato quando si inserisce una scadenza Project Work, mantenendo le scelte esplicite.

## v4.3.2 - 27/11/2026

**Tipo:** Patch

Le modifiche dai modali del database vengono salvate sul posto, senza ricaricare né reimpostare l'elenco.

- I salvataggi dei modali di esami e sessioni di laurea avvengono tramite AJAX.
- Viene aggiornata solo la riga interessata e il modale si chiude, mantenendo la posizione di scorrimento corrente.

## v4.3.1 - 27/11/2026

**Tipo:** Patch

Dopo il salvataggio di un modale, ogni vista del database mantiene filtri, righe caricate e posizione di scorrimento.

- Dopo aver salvato un esame o una sessione di laurea, vengono ripristinati lo stato dei filtri, il numero di blocchi caricati e la posizione di scorrimento precedenti.
- Rimosso il CSV di esempio non utilizzato.

## v4.3.0 - 27/11/2026

**Tipo:** Minore

La paginazione numerata è sostituita dal caricamento allo scorrimento in entrambi i database di amministrazione.

- Esami e sessioni di laurea vengono caricati a blocchi successivi man mano che si scorre.
- Il filtro resta attivo e le nuove righe vengono aggiunte senza ripetere le intestazioni della tabella.

## v4.2.2 - 20/11/2026

**Tipo:** Patch

Le opzioni del menu a tendina del tipo di corso sono ordinate alfabeticamente in base alle etichette visibili.

- Lo stesso ordine alfabetico è applicato al modale dell'esame, al generatore di shortcode e ai filtri del database.
- Le opzioni del modale sono generate dall'elenco condiviso delle etichette dei tipi di corso.

## v4.2.1 - 20/11/2026

**Tipo:** Patch

I nomi descrittivi dei tipi di corso vengono mostrati in modo coerente in tutta l'interfaccia.

- Le etichette complete dei tipi di corso appaiono nel generatore di shortcode, nei filtri degli esami, nella tabella dell'archivio e nelle intestazioni dei calendari pubblici.
- I codici corso e i nomi completi importati, senza distinzione tra maiuscole e minuscole, vengono normalizzati ai codici canonici, mantenendo la compatibilità con i record e gli shortcode `MASTER` preesistenti.
- Il CSV di esempio ora usa il codice corso canonico `M`.

## v4.2.0 - 20/11/2026

**Tipo:** Minore

Aggiunte scelte fisse del tipo di corso con etichette descrittive nel modale delle sessioni d'esame.

- Vengono salvati i codici dei tipi di corso selezionati, mentre nel modale di aggiunta/modifica compaiono le descrizioni complete in italiano.
- I codici `M` e `AF` sono supportati nelle intestazioni dei calendari pubblici e i record `MASTER` preesistenti restano modificabili.

## v4.1.0 - 20/11/2026

**Tipo:** Minore

Vengono salvati gli ID degli anni accademici, mostrando però le etichette complete.

- I valori preesistenti nel formato AAAA/AAAA+1 vengono normalizzati durante la migrazione all'ID dell'anno di inizio a quattro cifre.
- Sono accettati input e shortcode con l'anno completo del formato precedente, ma vengono salvati e generati gli ID canonici.
- Le etichette complete degli anni accademici vengono ricostruite nelle tabelle di amministrazione, nei filtri, nei controlli degli shortcode e nei calendari pubblici.

## v4.0.13 - 20/11/2026

**Tipo:** Patch

I metadati di aggiornamento obsoleti vengono invalidati quando si carica una nuova versione del plugin.

- Le transient di aggiornamento di WordPress e GitHub vengono cancellate una sola volta quando cambia la versione installata di Calendari.
- L'updater di GitHub è registrato anche nel cron, oltre che nelle richieste di amministrazione.

## v4.0.12 - 20/11/2026

**Tipo:** Patch

Consentita la modifica di ID corso e gruppi nei record di esami passati.

- Rimossa la vecchia protezione sui record storici che ignorava le modifiche del modale a `CDS_IDS` e `GRUPPO`.
- La modifica diretta delle sessioni di laurea resta invariata; il salvataggio dal modale è stato verificato separatamente.

## v4.0.11 - 20/11/2026

**Tipo:** Patch

Rimosse le offerte di aggiornamento obsolete dopo che WordPress installa la versione corrente del plugin.

- Cancellata la vecchia risposta di aggiornamento del plugin in cache quando non è più recente della versione installata.
- La versione corrente resta elencata come supportata quando non sono disponibili aggiornamenti.

## v4.0.10 - 20/11/2026

**Tipo:** Patch

Corretti i metadati di versione del plugin usati da WordPress dopo gli aggiornamenti.

- Impostata la versione nell'intestazione del plugin e a runtime su v4.0.10, così WordPress non ripropone più lo stesso aggiornamento.

## v4.0.9 - 20/11/2026

**Tipo:** Patch

Allineato il margine destro della colonna Azioni a quello delle altre colonne della tabella.

- Aggiunto lo stesso padding destro della prima colonna, mantenendo l'intestazione Azioni allineata ai relativi controlli.

## v4.0.8 - 20/11/2026

**Tipo:** Patch

Ristretta la colonna Azioni e semplificata la modifica di CDS_IDS.

- Ridotto lo spazio vuoto nella colonna Azioni e aumentata la distanza tra i controlli.
- Usato un editor CDS_IDS su una sola riga, con valori separati da virgola e l'etichetta facoltativa richiesta.
- Mantenute le righe compatte degli esami e il layout responsive dei campi dello shortcode.

## v4.0.7 - 20/11/2026

**Tipo:** Patch

Allineati i controlli delle tabelle admin, la spaziatura delle righe e i campi del generatore di shortcode.

- Allineata l'intestazione Azioni al bordo sinistro dei relativi pulsanti.
- Assegnata più larghezza di tabella a CDS_IDS e ridotta l'altezza di riga, così le righe normali corrispondono a quelle della tabella delle sessioni di laurea.
- Riempita la riga del generatore di shortcode con sei campi uguali, poi riadattata in base alla larghezza del contenitore.

## v4.0.6 - 20/11/2026

**Tipo:** Patch

Allineate le tabelle admin e adattato il generatore di shortcode allo spazio disponibile.

- Centrati l'intestazione Azioni degli esami e i relativi controlli nella stessa colonna responsive.
- Uniformata la spaziatura delle righe della tabella esami a quella della tabella delle sessioni di laurea, consentendo l'a capo dei codici corso solo tra un ID e l'altro.
- Usata una griglia fluida nel generatore di shortcode, così i campi condividono la stessa riga quando lo spazio lo permette.

## v4.0.5 - 20/11/2026

**Tipo:** Patch

Mantenuto lo stato attivo di Calendari dopo che WordPress completa l'aggiornamento del plugin.

- Registrato se il plugin era attivo prima dell'inizio dell'aggiornamento.
- Ripristinata l'attivazione dopo un aggiornamento riuscito solo se il plugin era attivo in precedenza.
- Mantenuto lo stato di attivazione di rete nelle installazioni multisito.

## v4.0.4 - 20/11/2026

**Tipo:** Patch

Area di lavoro admin espansa in modo fluido e andata a capo naturale per gli elenchi di codici corso.

- Usata tutta la larghezza disponibile dell'area contenuti di WordPress invece di un massimo fisso.
- Moduli, filtri, tabelle e finestre di dialogo del backend si adattano allo spazio ampliato.
- Ogni CDS ID resta integro e l'elenco va a capo tra un ID e l'altro solo quando necessario.

## v4.0.3 - 19/11/2026

**Tipo:** Patch

Rese disponibili le impostazioni di aggiornamento automatico e aggiornati su richiesta i dati delle release di GitHub.

- Comunicato a WordPress il supporto agli aggiornamenti anche quando la versione installata è già aggiornata.
- Ignorata la risposta della release GitHub in cache durante un controllo forzato degli aggiornamenti.

## v4.0.2 - 19/11/2026

**Tipo:** Patch

Elenchi dei codici corso su più righe nell'editor e nella tabella del database esami.

- Mostra ogni codice `CDS_IDS` su una riga separata nel database in amministrazione.
- Usa un campo multilinea per modificare i codici corso, mantenendo il salvataggio e l'importazione separati da virgole.

## v4.0.1 - 19/11/2026

**Tipo:** Patch

Corretto il riconoscimento degli aggiornamenti automatici per i nomi degli asset delle release GitHub.

- Accetta sia il nome del file ZIP della release normalizzato da GitHub con i punti, sia i nomi contenenti spazi.

## v4.0.0 - 19/11/2026

**Tipo:** Maggiore

Ritorno alle assegnazioni dei corsi a livello di evento e semplificazione dell'output del calendario raggruppato.

- Salva gli ID dei corsi, separati da virgole, direttamente su ogni riga evento d'esame e li importa insieme all'evento.
- Il nome del gruppo è facoltativo; viene mostrata una tabella per ogni gruppo con nome, mantenendo le etichette dei codici corso e omettendo il titolo per gli eventi senza gruppo.
- Aggiunti aggiornamenti sicuri con un solo clic dalle release pubbliche di GitHub, senza incorporare credenziali.
- Migra le assegnazioni dei corsi esistenti nelle righe degli eventi senza eliminare i record del calendario.

## v3.0.1 - 16/10/2026

**Tipo:** Patch

Completata la gestione flessibile dei gruppi di corsi e la popolazione del calendario dagli screenshot.

- Salva gli ID dei corsi nelle relazioni di appartenenza ai gruppi e nello storico degli eventi, non nelle righe del calendario.
- Aggiunti gruppi modificabili, assegnazioni facoltative, modifiche di appartenenza con data di efficacia, storico delle modifiche e sezioni del calendario senza gruppo.
- Aggiunto il nuovo formato di importazione eventi `GRUPPO`, scadenze facoltative per il Project Work e note di gruppo in italiano.
- Popolati i calendari CDS 2026/2027 CP, CO, Master e senza gruppo a partire dagli screenshot forniti.

## v3.0.0 - 16/10/2026

**Tipo:** Maggiore

Sostituiti i codici corso per singolo evento con gruppi di corsi configurabili e ricostruiti i dati del calendario esami 2026/2027.

- Rimosso `CDS_ID` dai record degli eventi d'esame; ora si usano gruppi facoltativi con appartenenza ai corsi e storico delle assegnazioni separati e legati all'anno accademico.
- Aggiunte le scadenze del Project Work e le note pubbliche a livello di gruppo per le coorti CLIL.
- Sostituito il formato CSV degli eventi precedente con `GRUPPO`; l'appartenenza ai corsi si gestisce separatamente.
- Con l'aggiornamento alla v3 vengono reimpostati gli eventi d'esame e le associazioni ai gruppi, mantenendo i record delle sessioni di laurea e le impostazioni di aspetto, e viene caricato il calendario dagli screenshot.
- I tipi di prova orale/scritta restano specifici degli eventi d'esame CDS.

## v2.13.2 - 16/10/2026

**Tipo:** Patch

Chiusura automatica delle notifiche temporanee in amministrazione.

- Chiude automaticamente dopo cinque secondi gli avvisi sull'esito delle azioni e i messaggi informativi del builder.
- Gli avvisi di validazione e di errore del builder restano visibili finché l'utente non li corregge o li chiude.

## v2.13.1 - 16/10/2026

**Tipo:** Patch

Sostituita la casella di controllo delle date di prenotazione con un menu a tendina di visibilità.

- Aggiunto il selettore `Date prenotazioni` con `Mostra` come impostazione predefinita e `Nascondi` per mostrare pubblicamente `DA DEFINIRE`.
- La selezione resta sincronizzata quando si aprono in modifica i record d'esame esistenti.

## v2.13.0 - 12/10/2026

**Tipo:** Minore

Aggiunti controlli di visibilità pubblica per i record del calendario e per le date di prenotazione.

- Aggiunte azioni occhio/occhio barrato per nascondere o ripristinare i record di esami e sessioni di laurea nei calendari pubblici, mantenendoli visibili in amministrazione.
- Aggiunta un'impostazione degli esami per mostrare entrambe le date di prenotazione come `DA DEFINIRE` nelle viste pubbliche a tabella e a griglia.
- Le impostazioni di visibilità vengono mantenute quando si importano aggiornamenti di record esistenti.

## v2.12.4 - 12/10/2026

**Tipo:** Patch

Vista a schede limitata al filtro tipo di prova Tutti nel builder.

- Disattiva la vista a schede quando `TIPO PROVA` è impostato su Orale o Scritto e la riattiva per Tutti.
- Riporta l'anteprima del builder alla Tabella se si seleziona un tipo di prova specifico mentre la vista a schede è attiva.
- Il comportamento dello shortcode diretto e la visualizzazione pubblica delle schede restano invariati.

## v2.12.3 - 12/10/2026

**Tipo:** Patch

Mantenuto lo stile della scheda selezionata nell'anteprima dello shortcode.

- Sostituiti gli stili di hover e focus dell'anteprima in amministrazione per la scheda selezionata, così il colore di accento resta visibile.
- Lo stile delle schede dello shortcode pubblico non cambia.

## v2.12.2 - 12/10/2026

**Tipo:** Patch

Mantiene la scheda selezionata ben visibile nell'anteprima dello shortcode.

- Conserva il riempimento con colore di accento, il bordo, l'ombra e il testo a contrasto della scheda attiva, anche con gli stili hover e focus dell'anteprima in area admin.
- Lascia invariato l'aspetto delle schede dello shortcode pubblico.

## v2.12.1 - 12/10/2026

**Tipo:** Patch

Perfeziona i controlli delle schede per adattarli allo stile configurato del calendario.

- Le schede scritto/orale diventano due controlli flottanti di uguale larghezza, senza sottolineatura.
- Usa il raggio configurato per le tabelle e la palette di accento esistente per le superfici delle schede e lo stato attivo.

## v2.12.0 - 12/10/2026

**Tipo:** Minore

Aggiunge una vista a schede del calendario esami, con tabelle separate per scritto e orale.

- Aggiunge la vista shortcode `view="tabs"` e la rende disponibile come `Tabbed View` nel builder per i calendari esami.
- Mostra le schede con tabelle separate `Prova Scritta` e `Prova Orale`, con navigazione da tastiera accessibile.
- Mantiene le viste esistenti: tabella, griglia, combinata e sessioni di laurea.

## v2.11.5 - 12/10/2026

**Tipo:** Patch

Mantiene neutra l'evidenziazione dei campi mancanti finché l'utente non tenta di generare un'anteprima.

- Non mostra classi di campo non valido né attributi ARIA da una query di anteprima obsoleta al caricamento della pagina.
- Applica lo stile di errore solo in base all'invio corrente dell'anteprima e lo rimuove da ogni campo man mano che viene selezionato il valore richiesto.

## v2.11.4 - 12/10/2026

**Tipo:** Patch

Applica lo stile di errore per i campi mancanti solo dopo un tentativo di anteprima.

- Mantiene i campi visivamente neutri al primo caricamento del builder, comprese le pagine con una query di anteprima obsoleta.
- Applica `aria-invalid` e lo stile di errore in base al tentativo di anteprima corrente lato client, poi rimuove lo stato dai campi completati quando cambiano le selezioni.

## v2.11.3 - 12/10/2026

**Tipo:** Patch

Evidenzia i campi mancanti del builder shortcode con un feedback di errore accessibile.

- Contrassegna i campi obbligatori mancanti per le anteprime di esami e sessioni di laurea con un bordo rosso tenue e uno stile dell'etichetta dedicato.
- Identifica i campi non validi con `aria-invalid`, sposta il focus sul primo campo mancante e mostra un toast di errore.
- Rimuove lo stato di campo mancante man mano che le selezioni richieste vengono completate.

## v2.11.2 - 12/10/2026

**Tipo:** Patch

Usa lo stile toast esistente per il feedback AJAX del builder shortcode.

- Mostra aggiornamenti delle opzioni, stati vuoti ed errori AJAX del builder con lo stile toast già in uso in alto a destra.
- Mantiene accessibile il feedback di caricamento con uno stato per screen reader e lo stato di occupato del modulo.

## v2.11.1 - 12/10/2026

**Tipo:** Patch

Evita conflitti tra istanze duplicate del plugin durante gli aggiornamenti tramite ZIP.

- Salta il caricamento di copie aggiuntive di Calendari e mostra un avviso in area admin per disattivare i duplicati.
- Mantiene il builder shortcode basato su AJAX e senza ricaricamento introdotto nella v2.11.0.

## v2.11.0 - 09/10/2026

**Tipo:** Minore

Rende reattive le selezioni del builder shortcode e richiede la scelta esplicita del tipo di calendario.

- Parte senza alcun tipo di calendario selezionato e mantiene disabilitati i controlli dipendenti finché non ne viene scelto uno.
- Carica anni accademici e tipi di corso tramite un endpoint AJAX protetto da nonce, senza ricaricare la pagina admin.
- Cancella l'output obsoleto di shortcode e anteprima quando cambiano le selezioni del builder.

## v2.10.3 - 07/10/2026

**Tipo:** Patch

Permette alle colonne del database di adattarsi al contenuto, mantenendo fissa la colonna Azioni.

- Usa il layout automatico per entrambe le tabelle del database, così campi lunghi e brevi ricevono larghezze adeguate al contenuto.
- Mantiene la colonna Azioni fissa a 112px per un posizionamento uniforme delle icone.

## v2.10.2 - 07/10/2026

**Tipo:** Patch

Colonna Azioni a larghezza fissa e larghezza residua della tabella del database distribuita tra le colonne dei dati.

- Applicata una colonna Azioni a larghezza fissa uniforme alle tabelle del database delle sessioni di laurea e degli esami.
- Usato il layout di tabella fisso, così tutte le colonne restanti si dividono la larghezza disponibile.

## v2.10.1 - 07/10/2026

**Tipo:** Patch

Corrette le azioni di modifica degli esami dopo il filtraggio AJAX e mostrati mese/anno ricavati dalla data.

- Mostra `DATA_ESAMI` come mese e anno sia nel database degli esami sia nel calendario pubblico degli esami.
- Delegati i clic di modifica di sessioni di laurea ed esami, così le righe sostituite via AJAX restano modificabili.

## v2.10.0 - 07/10/2026

**Tipo:** Minore

Aggiunta la gestione degli appelli d'esame tramite finestre modali e il mese degli esami ora deriva da DATA_ESAMI.

- Aggiunte finestre modali condivise di creazione/modifica e azioni di riga con sole icone nel database degli esami.
- Ricava e memorizza `mese` da `DATA_ESAMI` nei salvataggi da amministrazione, nelle importazioni e nelle scritture sul database.
- Ricava la visualizzazione del mese degli esami e i filtri per mese direttamente da `DATA_ESAMI`.
- Continuano a essere accettati i file di importazione precedenti contenenti `MESE`, ma il mese fornito viene ignorato; il CSV di esempio è stato aggiornato e non lo include più.
- Usato il cursore a puntatore per le azioni con icone.

## v2.9.0 - 07/10/2026

**Tipo:** Minore

Filtri e paginazione del database ora applicati in modo asincrono, senza ricaricare la pagina.

- I risultati vengono aggiornati tramite un endpoint AJAX di amministrazione protetto da nonce quando i filtri cambiano o vengono azzerati.
- Mantenuti lo stato dei filtri attivi, il conteggio dei risultati, la paginazione e un feedback accessibile di caricamento/errore.
- L'icona di cancellazione dei filtri resta disattivata finché non ci sono filtri attivi.

## v2.8.2 - 07/10/2026

**Tipo:** Patch

I filtri del database si applicano automaticamente e la compatta icona del filtro ora cancella i filtri attivi.

- Il filtro viene applicato subito alla selezione di un'opzione.
- L'icona del filtro resta disattivata se non ci sono filtri attivi; quando è attiva, cancella tutti i filtri.
- I campi dei filtri si adattano alla larghezza disponibile mantenendo l'ingombro compatto del pulsante con icona.

## v2.8.1 - 07/10/2026

**Tipo:** Patch

Filtro delle sessioni di laurea più compatto, azioni di eliminazione distinte e anno ricavato dalla data mostrato accanto al mese.

- Il pulsante di testo del filtro è sostituito da un pulsante accessibile con l'icona filtro di Tabler.
- Usato lo stile rosso, con stati hover/focus coerenti, per le azioni di eliminazione con icona.
- Nella tabella del database delle sessioni di laurea vengono mostrati mese e anno ricavati dalla data di ciascuna sessione.

## v2.8.0 - 07/10/2026

**Tipo:** Minore

Rivisti l'inserimento delle sessioni di laurea e le azioni di riga con una finestra modale condivisa di creazione/modifica.

- La riga di aggiunta in linea e il badge del numero di record sono sostituiti da un pulsante “Nuova Sessione”.
- Una sola finestra modale per creare e modificare le sessioni, con i campi AA_ID, DATA e SEDE.
- Le etichette visibili di modifica/eliminazione sono sostituite da azioni di riga accessibili con sole icone.
- Il webfont Tabler Icons, con versione bloccata, viene caricato da jsDelivr per le icone di modali e azioni.

## v2.7.8 - 07/10/2026

**Tipo:** Patch

Rimosso l'inutile riallineamento del mese nelle righe esistenti, mantenendo i valori ricavati dalla data per i nuovi salvataggi.

- Rimossi la scansione all'avvio e il riavvio della scrittura dei mesi delle sessioni di laurea memorizzati.
- Il mese memorizzato continua a essere ricavato dalla data in inserimento e aggiornamento, e l'output resta basato sulla data.

## v2.7.7 - 07/10/2026

**Tipo:** Patch

Continua a normalizzare i mesi validi delle sessioni di laurea anche quando righe precedenti contengono date non valide.

- Le date precedenti non valide vengono saltate e registrate nel log, invece di interrompere il riallineamento dei mesi rimanenti.
- Il contrassegno di migrazione con versione avanza solo dopo la sincronizzazione di tutte le righe valide.

## v2.7.6 - 07/10/2026

**Tipo:** Patch

La migrazione una tantum dei mesi delle sessioni di laurea ora aggiorna ogni riga memorizzata tramite il parser della data.

- Ricava ogni mese esistente dalla relativa data e salva le differenze riga per riga.
- Il contrassegno di migrazione indipendente avanza solo dopo la sincronizzazione di ogni record.

## v2.7.5 - 07/10/2026

**Tipo:** Patch

Il recupero del mese delle sessioni di laurea ora viene eseguito indipendentemente dall'impostazione generale della versione del database.

- Il recupero del mese a partire dalla data è tracciato con una propria opzione di migrazione una tantum e viene ritentato fino al successo.
- I valori del mese derivati dalla data vengono mantenuti per le sessioni di laurea nuove e modificate.

## v2.7.4 - 07/10/2026

**Tipo:** Patch

La data della sessione è ora l'unica fonte per i valori di mese e anno delle sessioni di laurea.

- Rimosso l'inserimento manuale del mese nella creazione e modifica delle sessioni di laurea.
- Il mese viene ricavato dalla data e salvato a ogni inserimento e aggiornamento di una sessione di laurea.
- I mesi delle sessioni di laurea già salvate vengono normalizzati a partire dalle date durante l'aggiornamento del database.
- Le etichette di mese e anno delle sessioni di laurea sono ricavate direttamente dalla data salvata.

## v2.7.3 - 07/10/2026

**Tipo:** Patch

Mese e anno delle sessioni di laurea ora iniziano con la maiuscola e i campi del generatore validi solo per gli esami reagiscono ai cambi di tipo di calendario.

- Il mese nelle etichette della tabella delle sessioni di laurea ora ha l'iniziale maiuscola, mentre l'anno continua a essere ricavato da `DATA`.
- I campi dello shortcode validi solo per gli esami vengono disattivati e resi grigi subito quando si selezionano le sessioni di laurea.
- Le scelte dell'anno accademico vengono aggiornate quando si passa tra calendari degli esami e delle sessioni di laurea.

## v2.7.2 - 02/10/2026

**Tipo:** Patch

Rese più chiare le impostazioni dello shortcode per le sessioni di laurea e la visualizzazione di mese e anno.

- I controlli dello shortcode validi solo per gli esami restano visibili ma disattivati per i calendari delle sessioni di laurea.
- Aggiunto l'anno, ricavato dalla data di ciascuna sessione, accanto al mese nella tabella delle sessioni di laurea generata.

## v2.7.1 - 02/10/2026

**Tipo:** Patch

Corretta l'inizializzazione dello shortcode per i calendari delle sessioni di laurea.

- La dipendenza del database delle sessioni di laurea viene ora passata al renderer dello shortcode all'avvio del plugin.
- Risolta l'incongruenza negli argomenti del costruttore dello shortcode che causava un errore di avvio di WordPress.

## v2.7.0 - 02/10/2026

**Tipo:** Minore

Aggiunti i calendari delle sessioni di laurea al generatore di shortcode e al renderer pubblico.

- Aggiunti gli anni accademici delle sessioni di laurea al generatore di shortcode.
- Gli shortcode delle sessioni di laurea vengono generati con `tipologia="laurea"`, `aa_id` e la vista selezionata.
- Le sessioni di laurea vengono mostrate in vista tabella, griglia o combinata usando mese, data e sede.
- Mantenuti la sintassi e il comportamento degli shortcode degli esami esistenti.

## v2.6.3 - 02/10/2026

**Tipo:** Patch

Tutte le notifiche di amministrazione generate dal plugin sono state spostate in toast in alto a destra.

- Applicato il posizionamento fisso dei toast agli avvisi di convalida dello shortcode e alle notifiche informative e di avviso.
- Gli errori di record mancante sono stati convertiti in toast, così non spostano più il contenuto della pagina.
- Tutte le notifiche di salvataggio, importazione, aggiornamento ed eliminazione restano nello stesso livello di toast.

## v2.6.2 - 02/10/2026

**Tipo:** Patch

Le notifiche delle azioni di amministrazione sono state spostate in un toast fisso in alto a destra.

- Le notifiche di stato sono posizionate sopra l'interfaccia di amministrazione e non spostano più schede e tabelle.
- Il toast è stato rifinito per adattarsi alla palette di amministrazione esistente e alle schede con angoli arrotondati.
- Regolato il posizionamento del toast per la barra degli strumenti di amministrazione mobile di WordPress.

## v2.6.1 - 02/10/2026

**Tipo:** Patch

Riprogettata la pagina di amministrazione delle sessioni di laurea come tabella filtrabile con inserimento in linea.

- Aggiunti filtri con ricerca, basati sul database, per anno accademico, mese, data e sede.
- Il modulo di inserimento sempre visibile è stato sostituito da una prima riga vuota nella tabella con l'azione `Salva`.
- Modifica ed eliminazione restano disponibili per le sessioni di laurea salvate.

## v2.6.0 - 02/10/2026

**Tipo:** Minore

Aggiunto un database di backend separato per le sessioni di laurea.

- Aggiunti i record manuali delle sessioni di laurea con anno accademico, mese, data e sede.
- Aggiunti elenco, modifica ed eliminazione dei record delle sessioni di laurea nel backend.
- I dati delle sessioni di laurea sono conservati in una tabella WordPress dedicata, separata dai record degli esami.
- Aggiunti l'installazione automatica della tabella e gli aggiornamenti basati sulla versione.

## v2.5.3 - 02/10/2026

**Tipo:** Patch

Rimossa la doppia freccia dei menu a tendina e forzato il cursore a puntatore.

- Disegna un unico chevron CSS su ogni pulsante dei menu a tendina, senza un glifo freccia separato.
- Forza il cursore a puntatore sui pulsanti dei menu a tendina e sulle opzioni selezionabili.

## v2.5.2 - 02/10/2026

**Tipo:** Patch

Rimossa la doppia freccia dei menu a tendina e ripristinati i cursori a puntatore.

- Rimossa la freccia testuale che duplicava il chevron CSS.
- Aggiunti i cursori a puntatore ai pulsanti dei menu a tendina e alle opzioni selezionabili.

## v2.5.1 - 02/10/2026

**Tipo:** Patch

Arrotondati i controlli a tendina del repository per uniformarli al design esistente dell'amministrazione.

- Arrotondati i pulsanti dei menu a tendina e le righe delle opzioni per uniformarli allo stile esistente dei campi dei moduli.
- Raggio e ombra del pannello a tendina aperto allineati al design delle card dell'amministrazione.
- Aggiunto un contorno coerente per il focus-visible sui pulsanti dei menu a tendina.

## v2.5.0 - 02/10/2026

**Tipo:** Minore

Ridisegnati i filtri del repository degli esami come singoli menu a tendina con ricerca.

- Sostituiti i campi di ricerca e i controlli di selezione separati con un unico pulsante a tendina per ogni filtro.
- Aggiunto un campo di ricerca nel menu a tendina e opzioni selezionabili basate sul database per anno accademico, tipo di corso, codice corso, tipo di prova e mese.
- Mantenuti i nomi completi dei mesi in italiano nella tabella del repository e nel filtro del mese.
- Conservati il filtraggio esatto, la paginazione e la scheda selezionata del repository.

## v2.4.0 - 02/10/2026

**Tipo:** Minore

Aggiunti al repository degli esami filtri con ricerca basati sul database.

- Sostituiti i valori numerici dei mesi nel repository di amministrazione con i nomi completi dei mesi in italiano.
- Aggiunti filtri a tendina con ricerca, popolati dagli anni accademici, tipi di corso, codici corso, tipi di prova e mesi memorizzati.
- Applicato il filtraggio per valore esatto e mantenuta la scheda selezionata del repository all'invio dei filtri.
- Aggiunta un'opzione per filtrare i record senza tipo di prova, quando tali record esistono.

## v2.3.3 - 02/10/2026

**Tipo:** Patch

Aggiornate le etichette del calendario e dell'amministrazione per maggiore coerenza.

- Rinominate le etichette della finestra di prenotazione in `Prenotazioni` nella tabella e nella griglia pubbliche.
- Sostituite le etichette visibili `Codice breve` con la dicitura `Shortcode`.
- Aggiornate le etichette delle impostazioni di formato in `ACCENT`, `FONT` e `BORDER RADIUS`.
- Rinominata l'etichetta del filtro del generatore di shortcode in `TIPO PROVA`.

## v2.3.2 - 02/10/2026

**Tipo:** Patch

Rinominate le sezioni del database degli esami e delle sessioni di laurea.

- Rinominata la sezione degli esami in `Database Appelli d'Esame` nella navigazione e nel titolo della pagina.
- Rinominata la sezione delle sessioni di laurea in `Database Sessioni di Laurea` nella navigazione e nel titolo della pagina.
- Conservati i nomi delle schede e gli URL esistenti.

## v2.3.1 - 02/10/2026

**Tipo:** Patch

Perfezionate le maiuscole dei mesi isolati e gli esempi dei formati data.

- Messa la maiuscola ai nomi dei mesi isolati nella tabella pubblica e nel filtro mese dell'amministrazione, mantenendo in minuscolo le intestazioni mese-anno e le date.
- Uniformata ogni etichetta del selettore del formato data, mostrando un esempio seguito dal relativo schema di formato, con 25/08/1998 come data di riferimento.
- Mantenuto `DD/MM/YYYY` come predefinito ed etichettata l'opzione estesa `25 agosto 1998 (DD month YYYY)`.

## v2.3.0 - 02/10/2026

**Tipo:** Minore

Aggiunti i nomi dei mesi in italiano e formati di visualizzazione della data configurabili.

- Aggiunti preset per il formato data, incluso il formato lungo italiano `1 settembre 2026`, con `DD/MM/YYYY` come predefinito.
- Applicato il formato selezionato alle date del calendario pubblico e a quelle del repository di amministrazione.
- I nomi dei mesi sono ora in italiano in tabella, griglia e filtro mese, indipendentemente dalla lingua di WordPress.
- Rinominata la sezione visibile Grafica in Formato, conservando le impostazioni di aspetto esistenti.
- Tradotte in italiano le restanti etichette dell'interfaccia del plugin, la descrizione del plugin e i valori di esempio inclusi.
- Lasciati invariati i campi nativi di modifica della data e i valori di data importati o presenti nel database.

## v2.2.25 - 04/09/2026

**Tipo:** Patch

Rimossa l'ultima differenza nella struttura padre delle righe del titolo nell'amministrazione.

- Database Esami ora usa la stessa struttura diretta dell'intestazione condivisa di tutte le altre card di contenuto.
- Rimosso l'ultimo contenitore annidato del titolo e mantenute le regole condivise per la spaziatura del titolo.

## v2.2.24 - 04/09/2026

**Tipo:** Patch

Struttura dei titoli dell'area admin unificata e rimossi gli offset di layout del contenitore.

- Sostituito l'uso rimanente dei wrapper di titolo specifici per vista con un'unica classe di intestazione condivisa.
- L'intestazione condivisa è ora il primo elemento figlio diretto di ogni card di contenuto, incluso Database Esami.
- Normalizzata la spaziatura di titoli e descrizioni con regole esplicite per le intestazioni.
- Spostato il link di ritorno della modifica fuori dalla card, così non altera più la posizione del titolo.

## v2.2.23 - 04/09/2026

**Tipo:** Patch

Corrette le ultime differenze di allineamento dei titoli nell'area admin.

- Ancorata l'intestazione di Importazione allo stesso bordo superiore delle altre sezioni.
- Normalizzati altezza, allineamento e interlinea dei titoli delle schede di navigazione.

## v2.2.22 - 04/09/2026

**Tipo:** Patch

Standardizzata la posizione dei titoli delle sezioni admin e rimosso il codice inutilizzato confermato.

- Tutte le intestazioni delle sezioni admin passano ora dal wrapper condiviso section-intro.
- Rimossi i selettori CSS inutilizzati dell'area admin e pubblica.
- Rimossa la variabile RGB dell'accento non utilizzata e i metadati inutilizzati dei tipi di avviso.

## v2.2.21 - 04/09/2026

**Tipo:** Patch

Allineata la spaziatura della sezione Importazione a quella delle altre sezioni admin.

- Ripristinato il padding condiviso della card per il titolo di Importazione.
- Applicato il wrapper section-intro condiviso usato dalle altre schede.
- Reso uniforme su tutti i lati il padding del sottomodulo Browse/Import.

## v2.2.20 - 04/09/2026

**Tipo:** Patch

Corretto il rendering dei controlli di Importazione e bilanciata la spaziatura della card.

- Centrato il testo del controllo nativo Browse senza artefatti di rendering flex.
- Browse e Import restano sulla stessa riga con geometria dei controlli condivisa e fissa.
- Ridotto in modo simmetrico il padding verticale interno ed esterno.

## v2.2.19 - 04/09/2026

**Tipo:** Patch

Corretti il rendering finale dei controlli di Importazione e la spaziatura verticale.

- Browse e Import sono centrati verticalmente sulla stessa riga.
- Sostituito il rendering del pulsante nativo Browse basato su flex, che tagliava l'etichetta.
- Uniformata la tipografia dei controlli e ridotto lo spazio in eccesso nella parte bassa della card.

## v2.2.18 - 04/09/2026

**Tipo:** Patch

Completata la pulizia dell'allineamento e delle dimensioni dei controlli di Importazione.

- Normalizzati tipografia, dimensioni, padding e larghezza di Browse e Import.
- Entrambi i controlli restano sulla stessa riga con allineamento superiore coerente.
- Ridotta la spaziatura interna ed esterna di Importazione mantenendo la struttura esistente.

## v2.2.17 - 04/09/2026

**Tipo:** Patch

Browse e Import allineati sulla stessa riga e sullo stesso bordo verticale.

- Entrambi i controlli restano affiancati.
- Forzato il pulsante Import ad avere lo stesso allineamento superiore e la stessa altezza del campo file.

## v2.2.16 - 04/09/2026

**Tipo:** Patch

Il pulsante Import è ora allineato direttamente sotto il controllo del file.

- Rimosso l'allineamento a fine riga che spingeva il pulsante Import al bordo estremo.
- Struttura della card Importazione e allineamento di Browse invariati.

## v2.2.15 - 04/09/2026

**Tipo:** Patch

Rimosso lo spazio sinistro indesiderato prima del controllo Browse di Importazione.

- Rimosso il padding sinistro e destro dal contenitore del campo file.
- Struttura di Importazione e tutti gli stili non correlati lasciati invariati.

## v2.2.14 - 04/09/2026

**Tipo:** Patch

Ripristinata la struttura originale di Importazione e corretti i metadati dell'autore del plugin.

- Ripristinati la scheda di importazione originale a due colonne e il pannello del modulo annidato.
- Mantenute solo le correzioni esistenti all'allineamento del controllo file e del pulsante.
- Impostato l'autore del plugin su `LatinoF`.

## v2.2.13 - 04/09/2026

**Tipo:** Patch

Allineata Importazione al layout condiviso delle schede di amministrazione e alla spaziatura dell'avviso di Shortcode.

- Rimossi lo sfondo e il bordo del pannello annidato di Importazione.
- Uniformata la struttura di Importazione alle altre sezioni di amministrazione.
- Rimosso il margine aggiuntivo dell'avviso di stato per farlo coincidere esattamente con l'avviso di validazione di Shortcode.

## v2.2.12 - 04/09/2026

**Tipo:** Patch

I messaggi di stato delle azioni ora appaiono all'interno dei moduli e delle sezioni di origine.

- Riutilizzata la struttura dell'avviso di validazione di Shortcode per i messaggi di grafica, importazione, database e modifica.
- Aggiunto un salvataggio transitorio specifico per sezione, usato solo per conservare ogni messaggio dopo il reindirizzamento.
- Rimosso lo slot globale degli avvisi che causava la comparsa dei messaggi fuori dalla sezione di origine.

## v2.2.11 - 04/09/2026

**Tipo:** Patch

Corretti il comportamento dell'hover sulle schede, l'allineamento dei controlli di importazione e l'instradamento degli avvisi di stato.

- L'hover sulle schede resta statico: cambia solo il colore del testo, senza movimento né transizioni animate.
- Il selettore file e il pulsante Importa sono ora allineati in un unico layout responsive coerente.
- Gli avvisi di stato sono limitati alla scheda di amministrazione di origine, così non possono comparire in un'altra sezione.

## v2.2.10 - 04/09/2026

**Tipo:** Patch

Corretti stati della palette di amministrazione, layout di importazione, ombre, schede e stile degli avvisi.

- La pillola della versione ora corrisponde al colore di accento del pulsante principale.
- Aggiunto uno stato hover statico per le schede, senza movimento del testo.
- Le ombre ora sono nere neutre e il trattamento con ombre colorate è stato rimosso.
- Ricostruito il layout del modulo di importazione per un allineamento coerente su desktop e dispositivi mobili.
- Tutte le varianti degli avvisi di WordPress sono state uniformate alla palette derivata per gli avvisi.

## v2.2.9 - 04/09/2026

**Tipo:** Patch

Rimossi dall'interfaccia di amministrazione lo stile predefinito delle tabelle di WordPress e gli artefatti blu del focus sulle schede.

- Rimosso `widefat striped` dalla tabella Database Esami.
- Aggiunto uno stile derivato completo per righe, bordi, stato hover e larghezza delle tabelle di amministrazione.
- Sostituiti i contorni blu del focus di WordPress sulle schede con uno stile del focus basato sul colore di accento.

## v2.2.8 - 04/09/2026

**Tipo:** Patch

Rimossi i colori predefiniti di WordPress rimasti nelle sezioni controllate dal plugin.

- Pulsanti generici, avvisi, controlli file, campi dei moduli e paginazione dell'amministrazione ora usano la palette derivata.
- Evitato che i colori delle tabelle a righe alternate di WordPress interferiscano con le righe del calendario pubblico e di amministrazione.
- Mantenuta intatta tutta la logica di raggruppamento, ordinamento e gestione dei dati.

## v2.2.7 - 04/09/2026

**Tipo:** Patch

Rimossi dai fallback CSS i vecchi valori fissi della palette secondaria.

- Le tonalità di fallback CSS ora derivano dall'accento principale tramite `color-mix()`.
- `#037aa4` è conservato solo come valore predefinito intenzionale dell'accento.
- Rimosso l'uso del fallback RGB fisso per le ombre.

## v2.2.6 - 04/09/2026

**Tipo:** Patch

La palette completa ora deriva dall'accento selezionato, senza tonalità target fisse del passato.

- Colori deep, soft, row, surface, card, text, muted, line, border e contrast derivati dall'accento.
- Rimossa l'influenza del blu fisso di riferimento sui colori di accento personalizzati.
- Mantenuta intatta la logica esistente di raggruppamento, ordinamento e rendering delle tabelle.

## v2.2.5 - 04/09/2026

**Tipo:** Patch

Rimossi gli ultimi bianchi indipendenti dal calendario con tema e dall'interfaccia di amministrazione.

- Aggiunti alla palette di accento condivisa i colori derivati per card e contrasto.
- Applicati questi colori derivati a intestazioni e card pubbliche e di amministrazione.
- Mantenuto invariato il comportamento di raggruppamento e dati delle tabelle.

## v2.2.4 - 04/09/2026

**Tipo:** Patch

Corretta la propagazione completa del colore di accento personalizzato e ripristinata la colorazione alternata dei gruppi.

- Risolto il problema delle chiavi della palette non corrispondenti, che impediva ai colori derivati personalizzati di raggiungere il calendario pubblico.
- Superfici, bordi, separatori, testo e controlli di amministrazione ora usano le variabili della palette derivata.
- Ripristinata la colorazione alternata dei gruppi `calendari-row-alt` esistente, senza modificare la logica di raggruppamento.

## v2.2.3 - 04/09/2026

**Tipo:** Patch

Corretta la propagazione della palette con accento personalizzato.

- Corretto il renderer dello shortcode per usare le chiavi condivise della palette derivata.
- Applicati superfici e bordi derivati alle restanti aree CSS con tema.
- Ripristinata la colorazione alternata visibile dei gruppi, senza modificare la logica di raggruppamento della tabella.

## v2.2.2 - 04/09/2026

**Tipo:** Patch

Corretta la gerarchia della palette derivata della tabella.

- Rafforzato il bordo esterno della tabella usando il colore del bordo derivato dall'accento.
- Mantenuti morbidi i separatori interni e conservata la gerarchia blu di riferimento delle righe.

## v2.2.1 - 04/09/2026

**Tipo:** Patch

Completata l'implementazione della palette di accento e del ripristino grafico per singolo campo.

- Applicata la palette derivata condivisa all'interfaccia delle impostazioni di amministrazione.
- Aggiunti controlli di ripristino funzionanti per raggio dei bordi, font e accento.
- Garantito che i colori dei bordi della tabella derivino dall'accento selezionato.

## v2.2.0 - 04/09/2026

**Tipo:** Minore

Estesa la generazione della palette basata sull'accento e aggiunti ripristini grafici per singolo campo.

- I bordi della tabella e delle impostazioni di amministrazione ora derivano dall'accento selezionato.
- Applicata la palette della tabella all'interfaccia delle impostazioni di amministrazione.
- Aggiunte azioni di ripristino individuali per raggio dei bordi, font e accento.
- Mantenuto `#037aa4` come accento predefinito.

## v2.1.0 - 04/09/2026

**Tipo:** Minore

Semplificata la personalizzazione dei colori del calendario a un unico colore di accento.

- L'intestazione della tabella è sempre esattamente uguale all'accento selezionato.
- I colori tenue, intenso, delle righe e del testo vengono derivati automaticamente dall'accento.
- Rimossi i controlli indipendenti per i colori di intestazione, righe, testo e accento secondario.
- Impostato `#037aa4` come accento predefinito.

## v2.0.5 - 04/09/2026

**Tipo:** Patch

Corretto alla radice l'avviso di validazione dello shortcode.

- Sostituito il componente generico di avviso di WordPress con un elemento dedicato di validazione del modulo.
- Rimosso il workaround JavaScript di riposizionamento.
- L'elemento di validazione resta subito dopo il pulsante di anteprima nella griglia del modulo.

## v2.0.4 - 04/09/2026

**Tipo:** Patch

Aggiunto un fallback lato client per la posizione dell'avviso di validazione dello shortcode.

- Sposta l'avviso di validazione dopo il pulsante di anteprima quando arriva tramite il percorso generico degli avvisi di amministrazione.
- Mantiene lo stile a larghezza intera dell'avviso del builder.

## v2.0.3 - 04/09/2026

**Tipo:** Patch

Corretto l'avviso di validazione dello shortcode che compariva nell'area globale degli avvisi di amministrazione.

- Impedito che gli avvisi transitori generici appaiano sopra le schede nella scheda Shortcode.
- L'avviso di campi mancanti resta direttamente sotto `Genera anteprima`.

## v2.0.2 - 04/09/2026

**Tipo:** Patch

Corretta la posizione dell'avviso di validazione del builder dello shortcode.

- L'avviso relativo ad anno accademico e tipo di corso mancanti resta direttamente sotto il pulsante di anteprima.
- L'avviso ora occupa tutta la larghezza del modulo del builder.

## v2.0.1 - 04/09/2026

**Tipo:** Patch

Semplificate le etichette e i titoli del pannello di amministrazione.

- Rimosse le etichette kicker ridondanti dalle sezioni di amministrazione.
- Il titolo dell'anteprima è stato rinominato in `Anteprima`.
- La sezione grafica è stata rinominata in `Personalizzazione`.
- Il titolo del repository è stato rinominato in `Database Esami`.
- Semplificate le etichette del modulo di importazione e il testo del pulsante.
- Il controllo dell'angolo della tabella è stato rinominato in `Border radius`.

## v2.0.0 - 04/09/2026

**Tipo:** Maggiore

Separata la visibilità della colonna del tipo di prova dal filtro per tipo di prova nel generatore e nel renderer dello shortcode.

- Il parametro combinato `tipo_prova` dello shortcode è stato sostituito da `mostra_tipo_prova` e `filtro_tipo_prova`.
- Aggiunti il controllo indipendente della colonna `Mostra`/`Nascosta` e il filtro `Tutti`/`Orali`/`Scritte`.
- Lo shortcode generato viene ora mostrato in un campo di testo di sola lettura ad altezza fissa, con etichetta `SHORTCODE`.
- Gli shortcode esistenti che usano `tipo_prova` devono essere rigenerati con il nuovo generatore.

## v1.4.0 - 03/09/2026

**Tipo:** Minore

Migliorato il generatore di shortcode con selezioni basate sul database e gestione del tipo di contenuto.

- Aggiunto il primo selettore `Tipologia` con le opzioni `Esami` e `Laurea (WIP)`.
- I campi manuali `AA_ID` e `TIPO_CORSO` sono stati sostituiti da menu a tendina basati sul database.
- Le scelte del tipo di corso sono limitate ai valori disponibili per l'anno accademico selezionato.
- Aggiunto uno stato di lavori in corso ben visibile per gli shortcode delle sessioni di laurea.

## v1.3.3 - 03/09/2026

**Tipo:** Patch

Corretto l'allineamento verticale del testo nei menu a tendina dell'amministrazione.

- Rimosso il padding verticale dai menu di selezione dell'amministrazione.
- Applicata un'altezza di riga compatta per centrare verticalmente le etichette dei menu a tendina.

## v1.3.2 - 03/09/2026

**Tipo:** Patch

Uniformate le dimensioni dei controlli dell'amministrazione.

- Campi di testo, menu a tendina, campi numerici, campi file e pulsanti ora hanno la stessa altezza dei campi di testo.
- Il contenuto dei pulsanti è allineato verticalmente nell'altezza comune dei controlli.

## v1.3.1 - 03/09/2026

**Tipo:** Patch

Corretti la localizzazione dello shortcode e la gestione dei valori.

- Tradotte in italiano tutte le etichette pubbliche del calendario.
- Rimossi i vecchi alias inglesi dello shortcode.
- I valori di corso e di vista generati sono ora normalizzati in minuscolo.

## v1.3.0 - 03/09/2026

**Tipo:** Minore

Ristrutturato e ridisegnato il pannello di amministrazione di WordPress.

- Aggiunte le schede Shortcode, Database Esami, Database Sessioni di Laurea, Grafica e Importazione.
- Aggiunti la generazione visuale dello shortcode, l'azione di copia e l'anteprima lato server.
- Aggiunte le impostazioni grafiche salvate per raggio della tabella, tavolozza e famiglia di caratteri.
- Tradotta in italiano l'interfaccia di amministrazione.
- Lo stile di amministrazione precedente è stato sostituito con il linguaggio visivo del calendario.

## v1.2.11 - 03/09/2026

**Tipo:** Patch

Applicata in modo coerente la stessa spaziatura del titolo anche su mobile.

- Rimossa la regola per mobile che portava la distanza del titolo a `2rem`.
- Mantenuta la spaziatura condivisa di `1.15rem` tra titolo, pillole e tabella a qualsiasi larghezza.

## v1.2.10 - 03/09/2026

**Tipo:** Patch

Uniformata la spaziatura tra il titolo del calendario, le pillole CDS e la tabella.

- Ridotta la spaziatura eccessiva tra titolo e tabella.
- Riutilizzata la stessa distanza tra titolo, pillole e tabella.
- Evitato il rendering di un contenitore di pillole vuoto quando le pillole non sono applicabili.

## v1.2.9 - 03/09/2026

**Tipo:** Patch

Rifinita la presentazione del titolo del calendario e dell'intestazione della tabella.

- Ridotta la dimensione del titolo del calendario e applicato esplicitamente il font Nunito.
- Rimossa l'etichetta `Exam sessions` mantenendo le pillole CDS.
- Rimossa la spaziatura tra le lettere nell'intestazione della tabella.

## v1.2.8 - 03/09/2026

**Tipo:** Patch

Allineata la tipografia dell'intestazione della tabella a quella della Data esame.

- Impostati sia le intestazioni della tabella sia la Data esame sul peso `700` richiesto e su una dimensione coerente.
- Mantenuto Mese a `700` e il resto del contenuto della tabella con peso normale.
- Rimossa la modifica a `800` non richiesta.

## v1.2.7 - 03/09/2026

**Tipo:** Patch

Aumentato il peso visivo degli elementi della tabella richiesti in grassetto.

- Impostati intestazioni, Mese e Data esame sul peso `800`.
- Mantenuti Tipo di prova, Finestra di prenotazione e Sede con peso normale.

## v1.2.6 - 03/09/2026

**Tipo:** Patch

Preservato esplicitamente il grassetto per le intestazioni della tabella.

- Protetto il peso delle intestazioni della tabella dalle sovrascritture del tema.
- Limitato il grassetto previsto a intestazioni, Mese e Data esame.

## v1.2.5 - 03/09/2026

**Tipo:** Patch

Resi deterministici i pesi dei caratteri della tabella rispetto alle sovrascritture del tema.

- Forzato esplicitamente il grassetto per la Data esame.
- Mantenuti esplicitamente con peso normale Tipo di prova, Finestra di prenotazione e Sede.
- Preservato il grassetto per Mese e intestazioni della tabella.

## v1.2.4 - 03/09/2026

**Tipo:** Patch

Modificata la tipografia della tabella per limitare il grassetto ai campi principali.

- Mantenute in grassetto le intestazioni della tabella.
- Resi in grassetto Mese e Data esame.
- Impostati Tipo di prova, Finestra di prenotazione e Sede con peso normale.

## v1.2.3 - 03/09/2026

**Tipo:** Patch

Corretto il rendering degli angoli della tabella dopo il ridimensionamento proporzionale.

- Spostati il bordo e il raggio della tabella sul contenitore con overflow.
- Rimossi il raggio e il bordo in conflitto dalla tabella trasformata.
- Considerato il bordo del contenitore nel calcolo dell'altezza ridimensionata.

## v1.2.2 - 03/09/2026

**Tipo:** Patch

Migliorato l'adattamento della tabella e rimosso lo sfondo duplicato.

- Rimosso lo sfondo annidato dell'appello dietro la tabella.
- Mantenuto il contenuto della tabella su una sola riga senza scorrimento orizzontale.
- Aggiunto il ridimensionamento proporzionale della tabella quando la larghezza disponibile è inferiore a quella della tabella.
- Ricalcolata l'altezza del contenitore dopo il ridimensionamento per evitare contenuti tagliati.

## v1.2.1 - 03/09/2026

**Tipo:** Patch

Corretti il raggruppamento della tabella del calendario e la posizione della colonna del tipo di prova.

- Raggruppati i corpi della tabella per mese e `TIPO_PROVA`, non per finestra di prenotazione.
- Posizionato `TIPO_PROVA` come seconda colonna della tabella con rowspan a livello di gruppo.
- Mantenuti i rowspan della finestra di prenotazione all'interno di ogni gruppo di tipo, senza usarli come confini dei gruppi.

## v1.2.0 - 03/09/2026

**Tipo:** Minore

Aggiunti i dati opzionali del tipo di prova e le modalità di visualizzazione/filtro dello shortcode.

- Aggiunti importazione, salvataggio, validazione e modifica in amministrazione di `TIPO_PROVA` opzionale.
- I tipi di prova non vuoti accettati sono `Orale` e `Scritta`.
- Aggiunte modalità dello shortcode, senza distinzione tra maiuscole e minuscole, per mostrare tutti i tipi o filtrare per tipo.
- Ripristinato il CSS attivo allo stato precedente alla v1.1.8.

## v1.1.8 - 03/09/2026

**Tipo:** Patch

Impedito al CSS del tema di reintrodurre bordi indesiderati nelle celle del calendario.

- Aggiunto un reset con ambito limitato e priorità alta per i bordi delle celle del corpo della tabella.
- Preservati solo i separatori di gruppo a larghezza intera controllati dal plugin.
- Protetti border-collapse della tabella e il comportamento dei bordi delle intestazioni dalle sovrascritture del tema.

## v1.1.7 - 03/09/2026

**Tipo:** Patch

Ricostruiti i separatori della tabella raggruppata per eliminare gli artefatti nei bordi delle celle.

- Ogni gruppo di finestra di prenotazione viene ora mostrato in un proprio gruppo di righe della tabella.
- Rimossi i bordi dalle celle che si estendono su più righe.
- Aggiunto un unico divisore continuo tra i gruppi di prenotazione.

## v1.1.6 - 03/09/2026

**Tipo:** Patch

Allineati la struttura delle celle della tabella e il comportamento dei bordi a quelli di riferimento.

- Sostituite le celle di intestazione del mese nel corpo della tabella con celle dati compatibili con il riferimento.
- Rimossi i bordi intermedi all'interno delle righe raggruppate.
- Applicati i bordi solo alle celle che si estendono su più righe e ai confini dei gruppi di prenotazione.
- Rimosso il bordo dell'ultima riga sotto il contenuto della tabella.

## v1.1.5 - 03/09/2026

**Tipo:** Patch

Corretti i bordi della tabella raggruppata per corrispondere al layout di riferimento.

- Rimossi i bordi intermedi all'interno dei gruppi di prenotazione su più righe.
- Mantenuti i bordi solo ai confini dei gruppi e sulle celle che si estendono su più righe.
- Mantenuti bordi puliti per i mesi con più gruppi, come novembre.

## v1.1.4 - 03/09/2026

**Tipo:** Patch

Allineati gli intervalli di righe dei mesi e i bordi dei gruppi al layout del calendario di riferimento.

- Mostrata una cella del mese per ogni gruppo di finestra di prenotazione.
- Corretti i mesi con più gruppi, come novembre.
- Ripristinati bordi di fine gruppo puliti su tutte le celle della tabella.

## v1.1.3 - 03/09/2026

**Tipo:** Patch

Corretta la visualizzazione raggruppata di più date d'esame nello stesso mese.

- Aggiunti gli intervalli di righe per il mese quando più record consecutivi appartengono allo stesso mese.
- Aggiunti gli intervalli di righe per la finestra di prenotazione quando i record condividono le stesse date di prenotazione.
- Mantenuti data d'esame e sede ciascuna su una riga separata.

## v1.1.2 - 03/09/2026

**Tipo:** Patch

Corretta l'importazione di file con più date d'esame nello stesso mese.

- Incluso `DATA_ESAMI` nell'identità del record.
- Aggiunta una migrazione sicura del database dalla precedente identità a quattro campi.
- Mantenuto il comportamento di aggiornamento per lo stesso corso e la stessa data d'esame.

## v1.1.1 - 03/09/2026

**Tipo:** Patch

Corretta la visualizzazione di più sedi nei record del calendario importati.

- Le sedi separate da punto e virgola, virgola o a capo vengono ora divise in righe distinte.
- Applicata la stessa formattazione delle sedi in tabella, griglia e area di amministrazione.
- Mantenuto invariato il valore originale della sede salvato.

## v1.1.0 - 03/09/2026

**Tipo:** Minore

Aggiunto il supporto per la sede nei record del calendario importati e visualizzati.

- Aggiunto il campo `SEDE` all'archivio e alla migrazione del database.
- Aggiunto il supporto per l'importazione della sede da file CSV e XLSX.
- Aggiunte la modifica e la visualizzazione della sede nell'archivio di amministrazione e nello shortcode.
- Mantenuta la compatibilità con le importazioni legacy a sette colonne.

## v1.0.1 - 03/09/2026

**Tipo:** Patch

Rifinita la presentazione del calendario pubblico per corrispondere al design manuale approvato.

- La tabella è ora la vista predefinita dello shortcode.
- Aggiunto il sistema visivo con Nunito e le tonalità di blu, verde acqua e azzurro.
- Aggiunto CSS con ambito limitato per ridurre le interferenze degli stili del tema.
- Limitate le etichette CDS ID ai calendari Master, CO e CP.
- Rimosso CDS ID dall'output pubblico per gli altri tipi di calendario.

## v1.0.0 - 03/09/2026

**Tipo:** Minore

Rilascio iniziale del plugin WordPress Calendari.

- Aggiunto un archivio calendari personalizzato con identità composita del record.
- Aggiunte le importazioni CSV e XLSX con convalida e logica di inserimento o aggiornamento.
- Aggiunto un archivio di amministrazione per cercare, modificare ed eliminare i record.
- Aggiunto lo shortcode `[calendari]` con viste tabella, griglia e combinata.

