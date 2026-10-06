<?php

namespace Database\Seeders;

use App\Models\FiscalCodeValue;
use Illuminate\Database\Seeder;

// Codici ufficiali presi dal doc 16 (Tracciati record).
// Si può lanciare più volte: se un codice c'è già viene aggiornato.
class FiscalCodeValuesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->tables() as $codeSet => $rows) {
            foreach ($rows as [$code, $label, $source]) {
                FiscalCodeValue::query()->updateOrCreate(
                    ['code_set' => $codeSet, 'code' => $code],
                    ['label' => $label, 'source_reference' => $source],
                );
            }
        }
    }

    private function tables(): array
    {
        return [
            FiscalCodeValue::SET_GENRE => [...$this->genres2001(), ...$this->genres2019()],
            FiscalCodeValue::SET_PLACE_ORDER => $this->placeOrders(),
            FiscalCodeValue::SET_TITLE_TYPE => $this->titleTypes(),
            FiscalCodeValue::SET_OTHER_REVENUE => $this->otherRevenues(),
            FiscalCodeValue::SET_CANCELLATION_CAUSE => $this->cancellationCauses(),
        ];
    }

    private function genres2001(): array
    {
        return [
            ['01', 'CINEMA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['05', 'CALCIO (SERIE A/B ED INTERNAZIONALI)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['06', 'CALCIO (SERIE C E INFERIORI)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['07', 'TELEDIFFUSIONE IN FORMA CODIFICATA NEI LOCALI APERTI AL PUBBLICO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['08', 'DIFFUSIONE RADIO/TV CON ACCESSO CONDIZIONATO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['10', 'PUGILATO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['11', 'CICLISMO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['12', 'ATLETICA LEGGERA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['13', 'NUOTO E PALLANUOTO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['14', 'PALLACANESTRO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['15', 'PALLAVOLO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['16', 'RUGBY', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['17', 'BASEBALL', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['18', 'TENNIS', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['19', 'CONCORSI IPPICI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['20', 'SPORT INVERNALI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['21', 'AUTOMOBILISMO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['22', 'MOTOCICLISMO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['23', 'MOTONAUTICA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['24', 'CORSE CAVALLI (INGRESSI)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['26', 'ALTRI SPORT (INGRESSI)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['30', 'CASINO\' (INGRESSI)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['33', 'CASINO\' (PROVENTI DEL GIOCO)', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['45', 'TEATRO PROSA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['46', 'TEATRO PROSA DIALETTALE', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['47', 'TEATRO REPERTORIO NAPOLETANO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['48', 'TEATRO LIRICO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['49', 'BALLETTO CLASSICO E MODERNO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['50', 'OPERETTA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['51', 'RIVISTE - COMMEDIE MUSICALI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['52', 'CONCERTI CLASSICI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['53', 'CONCERTI MUSICA LEGGERA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['54', 'VARIETA\'', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['55', 'BURATTINI - MARIONETTE', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['56', 'RECITALS LETTERARI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['57', 'CONCERTI BANDISTICI-CORALI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['58', 'CONCERTI JAZZ', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['59', 'CONCERTI DI DANZA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['60', 'BALLO CON MUSICA DAL VIVO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['61', 'BALLO CON MUSICA PREREGISTRATA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['64', 'CONCERTINI CON MUSICA PREREGISTRATA', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['65', 'CONCERTINI CON MUSICA DAL VIVO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['68', 'CONCERTI FOLKLORISTICI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['70', 'FIERE', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['71', 'MOSTRE', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['75', 'CIRCO', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['76', 'SPETTACOLI VIAGGIANTI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['77', 'PARCHI DIVERTIMENTO E ACQUATICI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['78', 'UTILIZZAZIONE LUDICA DI STRUMENTI MULTIMEDIALI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['84', 'BOWLING', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['85', 'NOLEGGIO GO-KARTS', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['90', 'MANIFESTAZIONI MISTE', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
            ['98', 'ALTRI SPETTACOLI O INTRATTENIMENTI', 'Provv. AdE 23/7/2001, All. A, Tab. 1'],
        ];
    }

    // Aggiunti nel 2019: 54, 77 e 78 c'erano già e qui cambiano descrizione.
    private function genres2019(): array
    {
        return [
            ['04', 'Proiezioni in locali cinema diverse da spettacoli cinematografici', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['25', 'Sport con scommesse', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['41', 'Attività di carattere museale (mostre a carattere permanente)', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['42', 'Attività né di spettacolo, né di intrattenimento, diverse dall\'attività museale', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['54', 'Varietà/arte varia punto 4', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['74', 'Varietà/arte varia punto 3', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['72', 'Eventi di rilievo internazionale con aliquota agevolata', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['77', 'Parchi divertimento e Acquatici, con prevalenza attività viaggianti', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['78', 'Parchi da divertimento e acquatici, senza prevalenza attività viaggianti', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['91', 'Utilizzazione ludica di strumenti multimediali', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
            ['97', 'Altre attività di spettacolo congiunte ad altre non di spettacolo', 'Provv. AdE 223774/2019, All. B, p.1 lett. f'],
        ];
    }

    private function placeOrders(): array
    {
        return [
            ['AA', 'Anello A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['OA', 'Poltrona A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['AB', 'Anello B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['OB', 'Poltrona B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['AC', 'Anello C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['OC', 'Poltrona C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['CA', 'Curva A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['PA', 'Palco A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['CB', 'Curva B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['PB', 'Palco B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['CC', 'Curva C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['PC', 'Palco C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['DA', 'Distinti A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['PR', 'Prato', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['DB', 'Distinti B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['PT', 'Platea', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['DC', 'Distinti C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['RA', 'Parterre A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['GA', 'Gradinata A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['RB', 'Parterre B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['GB', 'Gradinata B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['RC', 'Parterre C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['GC', 'Gradinata C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['SA', 'Settore A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['HA', 'Galleria A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['SB', 'Settore B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['HB', 'Galleria B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['SC', 'Settore C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['HC', 'Galleria C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['TA', 'Tribuna A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['LA', 'Loggione A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['TB', 'Tribuna B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['LB', 'Loggione B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['TC', 'Tribuna C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['LC', 'Loggione C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['UN', 'Posto unico', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['MA', 'Poltronissima A', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['UP', 'Posto in piedi', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['MB', 'Poltronissima B', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
            ['MC', 'Poltronissima C', 'Provv. AdE 23/7/2001, All. A, Tab. 2'],
        ];
    }

    // Versione 2001: sostituita nel 2014 (Provv. 64294), che non abbiamo. Da verificare.
    private function titleTypes(): array
    {
        return [
            ['I1', 'Intero', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R1', 'Ridotto militari/ragazzi', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R2', 'Ridotto militari', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R3', 'Ridotto ragazzi', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R4', 'Ridotto anziani', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R5', 'Ridotto donna', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['R6', 'Ridotto circoli', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['RX', 'Ridotto generico', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['P1', 'Pomeridiano', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O1', 'Omaggio militari/ragazzi', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O2', 'Omaggio militari', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O3', 'Omaggio ragazzi', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O4', 'Omaggio anziani', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O5', 'Omaggio donna', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['O6', 'Omaggio circoli', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['OX', 'Omaggio generico', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['S1', 'Servizio', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['PB', 'Prestazione obbligatoria', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['PF', 'Prestazione facoltativa', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['PO', 'Prestazione omaggio', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['CB', 'Cessione obbligatoria', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['CF', 'Cessione facoltativa', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
            ['CO', 'Cessione omaggio', 'Provv. AdE 23/7/2001, All. A, Tab. 3 (versione 2001, superata dal Provv. 64294/2014: da verificare)'],
        ];
    }

    private function otherRevenues(): array
    {
        return [
            ['A1', 'Affitti', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['AP', 'Appalti di spettacoli e/o intrattenimenti', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['C1', 'Contributi Enti Pubblici', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['C2', 'Contributi Enti Pubblici Territoriali', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['C3', 'Contributi Soggetti Privati', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['C4', 'Contributi MBAC', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['CN', 'Cene', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['CO', 'Consumazioni', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['CS', 'Corrispettivi per soggiorno', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['GR', 'Guardaroba', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['LP', 'Libretto/Programma dell\'opera rappresentata', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['OA', 'Oblazioni da Partecipanti', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['ON', 'Oblazioni da non Partecipanti', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['P04', 'Altre prestazioni di servizi con IVA 4%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['P10', 'Altre prestazioni di servizi con IVA 10%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['P20', 'Altre prestazioni di servizi con IVA 20%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PC', 'Proventi del gioco soggetti ad imposta intrattenimenti (casinò)', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PE', 'Altri proventi esenti IVA', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PI', 'Altri proventi non imponibili IVA', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PN', 'Altri proventi non soggetti ad IVA ma soggetti ad imposta intrattenimenti', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PK', 'Parcheggio', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PP', 'Pubblicità', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['PR', 'Prenotazione tavolo/posto', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['QS', 'Quote sociali', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['RR', 'Cessione diritti radiofonici', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['RT', 'Cessione diritti televisivi', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['SN', 'Sponsorizzazioni in natura', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['SP', 'Sponsorizzazioni', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['V04', 'Altre cessioni di beni con IVA 4%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['V10', 'Altre cessioni di beni con IVA 10%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['V20', 'Altre cessioni di beni con IVA 20%', 'Provv. AdE 23/7/2001, All. A, Tab. 4'],
            ['FC', 'Prestazioni fuori campo IVA extra territorialità', 'Provv. AdE 223774/2019, All. B, p.1 lett. h'],
        ];
    }

    // Versione 2019 (001-010), sostituisce quella del 2002.
    private function cancellationCauses(): array
    {
        return [
            ['001', 'Errata compilazione', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['002', 'Stampa non valida', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['003', 'Transazione non completata', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['004', 'Annullamento su richiesta del cliente', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['005', 'Annullamento per motivi di servizio', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['006', 'Annullamento Evento', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['007', 'Annullamento per cambio nominativo', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['008', 'Annullamento per rivendita', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['009', 'Annullamento per furto/smarrimento', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
            ['010', 'Annullamento per sostituzione contestuale con titolo diverso di importo uguale o superiore (upselling)', 'Provv. AdE 223774/2019, All. B, p.1 lett. i, Tab. 5'],
        ];
    }
}
