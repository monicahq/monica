<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\AvailableLocales;
use App\Helpers\LocaleCollation;
use App\Helpers\NameFiling;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class NameFilingTest extends TestCase
{
    /** @return array<string, array{0: string, 1: list<array{0: string, 1: string, 2: string|null}>, 2: list<string>}> */
    public static function filedNames(): array
    {
        return [
            'en' => ['en', [['Schrute', 'Dwight', null], ['Halpert', 'Jim', null], ['Beesly', 'Pam', null], ['Scott', 'Michael', null], ['Martin', 'Angela', null]], ['Pam', 'Jim', 'Angela', 'Dwight', 'Michael']],
            'af_ZA' => ['af_ZA', [['Van der Merwe', 'Chané', null], ['Botha', 'Pieter', null], ['Venter', 'Marié', null], ['Le Roux', 'Johan', null], ['Du Plessis', 'Anika', null]], ['Pieter', 'Anika', 'Johan', 'Chané', 'Marié']],
            'ar_SA' => ['ar_SA', [['حداد', 'ليلى', null], ['خوري', 'عمر', null], ['سعيد', 'سلمى', null], ['عباس', 'كريم', null], ['نصار', 'هدى', null]], ['ليلى', 'عمر', 'سلمى', 'كريم', 'هدى']],
            'bg_BG' => ['bg_BG', [['Ангелова', 'Мария', null], ['Георгиев', 'Иван', null], ['Димитрова', 'Елена', null], ['Петров', 'Николай', null], ['Стоянова', 'Десислава', null]], ['Мария', 'Иван', 'Елена', 'Николай', 'Десислава']],
            'bn_BD' => ['bn_BD', [['চৌধুরী', 'তানিয়া', null], ['দাস', 'অমিত', null], ['বসু', 'রিনা', null], ['রায়', 'কবির', null], ['সেন', 'নীলা', null]], ['তানিয়া', 'অমিত', 'রিনা', 'কবির', 'নীলা']],
            'ca_ES' => ['ca_ES', [['Ferrer', 'Xavier', null], ['Garcia', 'Roser', null], ['Puig', 'Montse', null], ['Serra', 'Jordi', null], ['Vidal', 'Anna', null]], ['Xavier', 'Roser', 'Montse', 'Jordi', 'Anna']],
            'cs_CZ' => ['cs_CZ', [['Řezníček', 'Jana', null], ['Hrubý', 'Petr', null], ['Čermák', 'Tomáš', null], ['Chalupa', 'Lucie', null], ['Cibulka', 'Martin', null]], ['Martin', 'Tomáš', 'Petr', 'Lucie', 'Jana']],
            'da_DK' => ['da_DK', [['Andersen', 'Søren', null], ['Christensen', 'Mette', null], ['Hansen', 'Lars', null], ['Jensen', 'Freja', null], ['Nielsen', 'Anders', null]], ['Søren', 'Mette', 'Lars', 'Freja', 'Anders']],
            'de_DE' => ['de_DE', [['Becker', 'Ursula', null], ['Fischer', 'Stefan', null], ['Müller', 'Klaus', null], ['Schmidt', 'Heike', null], ['Weber', 'Anke', null]], ['Ursula', 'Stefan', 'Klaus', 'Heike', 'Anke']],
            'el_GR' => ['el_GR', [['Αλεξίου', 'Σοφία', null], ['Βλάχος', 'Νίκος', null], ['Γεωργίου', 'Μαρία', null], ['Δημητρίου', 'Ελένη', null], ['Παπαδόπουλος', 'Γιώργος', null]], ['Σοφία', 'Νίκος', 'Μαρία', 'Ελένη', 'Γιώργος']],
            'en_US' => ['en_US', [['Bernard', 'Andy', null], ['Flenderson', 'Toby', null], ['Hudson', 'Stanley', null], ['Kapoor', 'Kelly', null], ['Vance', 'Phyllis', null]], ['Andy', 'Toby', 'Stanley', 'Kelly', 'Phyllis']],
            'es_419' => ['es_419', [['Álvarez', 'Ximena', null], ['de la Cruz', 'Mateo', null], ['Gutiérrez', 'Valentina', null], ['Nuñez', 'Santiago', null], ['Ñáñez', 'Camila', null]], ['Ximena', 'Mateo', 'Valentina', 'Santiago', 'Camila']],
            'es_ES' => ['es_ES', [['García', 'Sofía', null], ['López', 'Pablo', null], ['Martínez', 'Lucía', null], ['Rodríguez', 'Javier', null], ['Sánchez', 'Carmen', null]], ['Sofía', 'Pablo', 'Lucía', 'Javier', 'Carmen']],
            'et_EE' => ['et_EE', [['Õunapuu', 'Liis', null], ['Tamm', 'Jaan', null], ['Šmidt', 'Kadri', null], ['Ärm', 'Peeter', null], ['Saar', 'Mari', null]], ['Mari', 'Kadri', 'Jaan', 'Liis', 'Peeter']],
            'fa_IR' => ['fa_IR', [['احمدی', 'نرگس', null], ['پاکزاد', 'آرش', null], ['جعفری', 'مریم', null], ['چمنی', 'سارا', null], ['گلستانی', 'کیان', null]], ['نرگس', 'آرش', 'مریم', 'سارا', 'کیان']],
            'fi_FI' => ['fi_FI', [['Heikkinen', 'Ville', null], ['Korhonen', 'Sanna', null], ['Mäkinen', 'Pekka', null], ['Nieminen', 'Liisa', null], ['Virtanen', 'Aino', null]], ['Ville', 'Sanna', 'Pekka', 'Liisa', 'Aino']],
            'fil_PH' => ['fil_PH', [['Bautista', 'Rosa', null], ['Cruz', 'Miguel', null], ['Mendoza', 'Jose', null], ['Reyes', 'Carlo', null], ['Santos', 'Andrea', null]], ['Rosa', 'Miguel', 'Jose', 'Carlo', 'Andrea']],
            'fr_CA' => ['fr_CA', [['Tremblay', 'Émile', null], ['Gagnon', 'Chantal', null], ['Bouchard', 'Mathieu', null], ['Roy', 'Geneviève', null], ['Côté', 'Olivier', null]], ['Mathieu', 'Olivier', 'Chantal', 'Geneviève', 'Émile']],
            'fr_FR' => ['fr_FR', [['Bernard', 'Théo', null], ['Dubois', 'Sophie', null], ['Lefèvre', 'Nicolas', null], ['Martin', 'Élodie', null], ['Petit', 'Camille', null]], ['Théo', 'Sophie', 'Nicolas', 'Élodie', 'Camille']],
            'ga_IE' => ['ga_IE', [['Breathnach', 'Siobhán', null], ['Céitinn', 'Pádraig', null], ['Daltún', 'Niamh', null], ['Nuinseann', 'Ciarán', null], ['Seoighe', 'Aoife', null]], ['Siobhán', 'Pádraig', 'Niamh', 'Ciarán', 'Aoife']],
            'hi_IN' => ['hi_IN', [['गुप्ता', 'राहुल', null], ['जोशी', 'अनीता', null], ['पटेल', 'विकास', null], ['मेहता', 'कविता', null], ['शर्मा', 'दीपक', null]], ['राहुल', 'अनीता', 'विकास', 'कविता', 'दीपक']],
            'gu_IN' => ['gu_IN', [['જોશી', 'અમિત', null], ['દેસાઈ', 'કિંજલ', null], ['પટેલ', 'રાહુલ', null], ['મહેતા', 'નેહા', null], ['શાહ', 'હેતલ', null]], ['અમિત', 'કિંજલ', 'રાહુલ', 'નેહા', 'હેતલ']],
            'he_IL' => ['he_IL', [['אברהם', 'תמר', null], ['ביטון', 'יוסף', null], ['כהן', 'נועה', null], ['לוי', 'איתי', null], ['מזרחי', 'מיכל', null]], ['תמר', 'יוסף', 'נועה', 'איתי', 'מיכל']],
            'hr_HR' => ['hr_HR', [['Šimić', 'Ivana', null], ['Horvat', 'Marko', null], ['Đurić', 'Petar', null], ['Čović', 'Lucija', null], ['Ćosić', 'Ante', null]], ['Lucija', 'Ante', 'Petar', 'Marko', 'Ivana']],
            'hu_HU' => ['hu_HU', [['Balogh', 'Zoltán', null], ['Horváth', 'Péter', null], ['Kovács', 'László', null], ['Nagy', 'Erzsébet', null], ['Tóth', 'Anna', null]], ['Zoltán', 'Péter', 'László', 'Erzsébet', 'Anna']],
            'is_IS' => ['is_IS', [['Stefánsson', 'Jón', null], ['Guðmundsdóttir', 'Björk', null], ['Jónsdóttir', 'Anna', null], ['Árnadóttir', 'Sigríður', null], ['Þórsson', 'Kristján', null]], ['Anna', 'Björk', 'Jón', 'Kristján', 'Sigríður']],
            'id_ID' => ['id_ID', [['Hidayat', 'Rina', null], ['Nugroho', 'Siti', null], ['Pratama', 'Budi', null], ['Santoso', 'Dewi', null], ['Wibowo', 'Agus', null]], ['Agus', 'Budi', 'Dewi', 'Rina', 'Siti']],
            'it_IT' => ['it_IT', [['Bianchi', 'Sofia', null], ['Colombo', 'Marco', null], ['Esposito', 'Luca', null], ['Rossi', 'Giulia', null], ['Russo', 'Alessandro', null]], ['Sofia', 'Marco', 'Luca', 'Giulia', 'Alessandro']],
            'ja_JP' => ['ja_JP', [['あおき', 'はると', null], ['いとう', 'なおき', null], ['かとう', 'たろう', null], ['さとう', 'けんじ', null], ['たなか', 'あい', null]], ['はると', 'なおき', 'たろう', 'けんじ', 'あい']],
            'kk_KZ' => ['kk_KZ', [['Кенжебеков', 'Данияр', null], ['Әбенова', 'Айгүл', null], ['Қасымова', 'Гүлнар', null], ['Ермекова', 'Әсел', null], ['Байжанов', 'Нұрлан', null]], ['Айгүл', 'Нұрлан', 'Әсел', 'Данияр', 'Гүлнар']],
            'ko_KR' => ['ko_KR', [['강', '하늘', null], ['김', '유진', null], ['박', '서연', null], ['이', '민준', null], ['최', '가은', null]], ['하늘', '유진', '서연', '민준', '가은']],
            'lt_LT' => ['lt_LT', [['Butkus', 'Tomas', null], ['Jankauskas', 'Rūta', null], ['Kazlauskas', 'Marius', null], ['Petrauskas', 'Jonas', null], ['Žukauskas', 'Aistė', null]], ['Tomas', 'Rūta', 'Marius', 'Jonas', 'Aistė']],
            'mr_IN' => ['mr_IN', [['कुलकर्णी', 'स्नेहा', null], ['गायकवाड', 'रोहन', null], ['जोशी', 'मंदार', null], ['देशपांडे', 'प्राची', null], ['पाटील', 'अमोल', null]], ['स्नेहा', 'रोहन', 'मंदार', 'प्राची', 'अमोल']],
            'ml_IN' => ['ml_IN', [['വാര്യർ', 'അഞ്ജലി', null], ['മേനോൻ', 'ദീപ', null], ['പിള്ള', 'മീര', null], ['നായർ', 'രാജേഷ്', null], ['കുറുപ്പ്', 'സുരേഷ്', null]], ['അഞ്ജലി', 'ദീപ', 'മീര', 'രാജേഷ്', 'സുരേഷ്']],
            'ms_MY' => ['ms_MY', [['bin Abdullah', 'Ramli', null], ['binti Nawawi', 'Zaharah', null], ['bin Sidek', 'Shahnon', null], ['a/p Manoharan', 'Malathi', null], ['binti Mohd. Arshad', 'Siti Aishah', null]], ['Malathi', 'Ramli', 'Shahnon', 'Siti Aishah', 'Zaharah']],
            'nb_NO' => ['nb_NO', [['Berg', 'Sigrid', null], ['Dahl', 'Olav', null], ['Hansen', 'Kari', null], ['Johansen', 'Ingrid', null], ['Larsen', 'Erik', null]], ['Sigrid', 'Olav', 'Kari', 'Ingrid', 'Erik']],
            'nl_NL' => ['nl_NL', [['Bakker', 'Willem', null], ['Jansen', 'Sanne', null], ['Mulder', 'Pieter', null], ['Smit', 'Lotte', null], ['Visser', 'Daan', null]], ['Willem', 'Sanne', 'Pieter', 'Lotte', 'Daan']],
            'pa_IN' => ['pa_IN', [['ਸਿੰਘ', 'ਜਸਪ੍ਰੀਤ', null], ['ਸਿੰਘ ਬੇਦੀ', 'ਅਮਨ', null], ['ਗਿੱਲ', 'ਹਰਪ੍ਰੀਤ', null], ['ਕੌਰ', 'ਸਿਮਰਨ', null], ['ਢਿੱਲੋਂ', 'ਨਵਦੀਪ', null]], ['ਜਸਪ੍ਰੀਤ', 'ਸਿਮਰਨ', 'ਹਰਪ੍ਰੀਤ', 'ਨਵਦੀਪ', 'ਅਮਨ']],
            'pl_PL' => ['pl_PL', [['Kowalski', 'Zofia', null], ['Lewandowski', 'Tomasz', null], ['Nowak', 'Piotr', null], ['Wiśniewski', 'Katarzyna', null], ['Zieliński', 'Anna', null]], ['Zofia', 'Tomasz', 'Piotr', 'Katarzyna', 'Anna']],
            'pt_BR' => ['pt_BR', [['Alves', 'Vitória', null], ['Barbosa', 'Rafael', null], ['Lima', 'Lucas', null], ['Oliveira', 'Gabriel', null], ['Souza', 'Beatriz', null]], ['Vitória', 'Rafael', 'Lucas', 'Gabriel', 'Beatriz']],
            'pt_PT' => ['pt_PT', [['Almeida', 'Tiago', null], ['Costa', 'Rita', null], ['Ferreira', 'João', null], ['Rodrigues', 'Inês', null], ['Silva', 'Ana', null]], ['Tiago', 'Rita', 'João', 'Inês', 'Ana']],
            'ro_RO' => ['ro_RO', [['Stanciu', 'Andrei', null], ['Șerban', 'Ioana', null], ['Tănase', 'Mihai', null], ['Toma', 'Elena', null], ['Țurcanu', 'Radu', null]], ['Andrei', 'Ioana', 'Mihai', 'Elena', 'Radu']],
            'ru_RU' => ['ru_RU', [['Андреев', 'Юлия', null], ['Белов', 'Сергей', null], ['Волков', 'Ольга', null], ['Иванов', 'Дмитрий', null], ['Смирнов', 'Анна', null]], ['Юлия', 'Сергей', 'Ольга', 'Дмитрий', 'Анна']],
            'si_LK' => ['si_LK', [['විජේසිංහ', 'අනුර', null], ['බණ්ඩාර', 'ගයාන්', null], ['ජයසූරිය', 'චමරි', null], ['ගුණවර්ධන', 'නිමල්', null], ['කුමාර', 'සුනිල්', null]], ['අනුර', 'ගයාන්', 'චමරි', 'නිමල්', 'සුනිල්']],
            'sr_Latn' => ['sr_Latn', [['Đorđević', 'Milica', null], ['Džajić', 'Stefan', null], ['Dimić', 'Ana', null], ['Ćirić', 'Nikola', null], ['Čolić', 'Jelena', null]], ['Jelena', 'Nikola', 'Ana', 'Stefan', 'Milica']],
            'sq_AL' => ['sq_AL', [['Shehu', 'Genti', null], ['Dhima', 'Ilir', null], ['Çela', 'Arben', null], ['Dervishi', 'Mirela', null], ['Cana', 'Blerta', null]], ['Blerta', 'Arben', 'Mirela', 'Ilir', 'Genti']],
            'sl_SI' => ['sl_SI', [['Žagar', 'Tina', null], ['Šuštar', 'Matej', null], ['Čeh', 'Nina', null], ['Kovač', 'Luka', null], ['Cerar', 'Miha', null]], ['Miha', 'Nina', 'Luka', 'Matej', 'Tina']],
            'sk_SK' => ['sk_SK', [['Ďurica', 'Jana', null], ['Hruška', 'Peter', null], ['Čech', 'Tomáš', null], ['Chovanec', 'Lucia', null], ['Cibuľa', 'Martin', null]], ['Martin', 'Tomáš', 'Jana', 'Peter', 'Lucia']],
            'sv_SE' => ['sv_SE', [['Andersson', 'Ulf', null], ['Berg', 'Sara', null], ['Johansson', 'Lars', null], ['Lindqvist', 'Karin', null], ['Svensson', 'Anna', null]], ['Ulf', 'Sara', 'Lars', 'Karin', 'Anna']],
            'sw_KE' => ['sw_KE', [['Hamisi', 'Rehema', null], ['Juma', 'Amani', null], ['Mushi', 'Neema', null], ['Mwangi', 'Wanjiru', null], ['Odhiambo', 'Baraka', null]], ['Rehema', 'Amani', 'Neema', 'Wanjiru', 'Baraka']],
            'ta_IN' => ['ta_IN', [['வேலு', 'அருண்', null], ['சுப்பிரமணியம்', 'கமலா', null], ['ரவி', 'செல்வம்', null], ['அண்ணாமலை', 'பிரியா', null], ['கண்ணன்', 'முருகன்', null]], ['அருண்', 'கமலா', 'செல்வம்', 'பிரியா', 'முருகன்']],
            'te_IN' => ['te_IN', [['పింగళి', 'వెంకయ్య', null], ['గురజాడ', 'అప్పారావు', null], ['టంగుటూరి', 'ప్రకాశం', null], ['కందుకూరి', 'వీరేశలింగం', null], ['దుగ్గిరాల', 'గోపాలకృష్ణయ్య', null]], ['వీరేశలింగం', 'అప్పారావు', 'ప్రకాశం', 'గోపాలకృష్ణయ్య', 'వెంకయ్య']],
            'th_TH' => ['th_TH', [['วงศ์สวัสดิ์', 'กมล', null], ['บุญมา', 'ชาย', null], ['ทองดี', 'ธนา', null], ['จันทร์', 'พร', null], ['กิตติ', 'สมชาย', null]], ['สมชาย', 'พร', 'ธนา', 'ชาย', 'กมล']],
            'tr_TR' => ['tr_TR', [['Demir', 'Zeynep', null], ['Irmak', 'Mehmet', null], ['İnce', 'Can', null], ['Kaya', 'Ayşe', null], ['Yılmaz', 'Emre', null]], ['Zeynep', 'Mehmet', 'Can', 'Ayşe', 'Emre']],
            'uk_UA' => ['uk_UA', [['Ґудзь', 'Оксана', null], ['Гнатюк', 'Тарас', null], ['Іваненко', 'Андрій', null], ['Єфименко', 'Соломія', null], ['Їжакевич', 'Богдан', null]], ['Тарас', 'Оксана', 'Соломія', 'Андрій', 'Богдан']],
            'uz_UZ' => ['uz_UZ', [['Aliyev', 'Zarina', null], ['Karimov', 'Rustam', null], ['Nazarov', 'Malika', null], ['Rahimov', 'Dilshod', null], ['Yusupov', 'Bekzod', null]], ['Zarina', 'Rustam', 'Malika', 'Dilshod', 'Bekzod']],
            'vi_VN' => ['vi_VN', [['Trần', 'Bình', 'Thị'], ['Nguyễn', 'An', 'Văn'], ['Nguyễn', 'Chi', 'Thị'], ['Lê', 'Dũng', 'Văn'], ['Phạm', 'Hoa', 'Thị']], ['An', 'Bình', 'Chi', 'Dũng', 'Hoa']],
            'zh_CN' => ['zh_CN', [['白', '伟', null], ['陈', '涛', null], ['李', '娜', null], ['王', '芳', null], ['张', '安', null]], ['伟', '涛', '娜', '芳', '安']],
            'zh_TW' => ['zh_TW', [['白', '偉', null], ['陳', '濤', null], ['李', '娜', null], ['王', '芳', null], ['張', '安', null]], ['芳', '偉', '娜', '安', '濤']],
        ];
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string|null}>  $names
     * @param  list<string>  $expectedGivenNames
     */
    #[Test]
    #[DataProvider('filedNames')]
    public function it_files_five_names_the_way_their_reader_looks_for_them(string $locale, array $names, array $expectedGivenNames): void
    {
        $sortKeys = [];

        foreach ($names as [$family, $given, $additional]) {
            $sortKeys[$given] = LocaleCollation::sortKey(NameFiling::sortName(locale: $locale, family: $family, given: $given, additional: $additional), $locale);
        }

        asort($sortKeys, SORT_STRING);

        $this->assertSame($expectedGivenNames, array_map(strval(...), array_keys($sortKeys)));
    }

    #[Test]
    public function it_holds_five_names_for_every_shipped_language(): void
    {
        $locales = array_keys(self::filedNames());
        $codes = AvailableLocales::codes();

        sort($locales);
        sort($codes);

        $this->assertSame($codes, $locales);
    }

    #[Test]
    public function it_files_a_dutch_name_after_its_particles(): void
    {
        $this->assertSame('gogh vincent van', NameFiling::sortName(locale: 'nl_NL', family: 'van Gogh', given: 'Vincent', additional: null));
        $this->assertSame('berg jan van der', NameFiling::sortName(locale: 'nl_NL', family: 'van der Berg', given: 'Jan', additional: null));
        $this->assertSame('berg jan van der', NameFiling::sortName(locale: 'nl_NL', family: 'Van Der Berg', given: 'Jan', additional: null));
        $this->assertSame('vandenberg jan', NameFiling::sortName(locale: 'nl_NL', family: 'Vandenberg', given: 'Jan', additional: null));
        $this->assertSame('van jan', NameFiling::sortName(locale: 'nl_NL', family: 'Van', given: 'Jan', additional: null));
    }

    #[Test]
    public function it_files_an_english_name_under_its_particles(): void
    {
        $this->assertSame('van gogh vincent', NameFiling::sortName(locale: 'en', family: 'van Gogh', given: 'Vincent', additional: null));
        $this->assertSame("d'arcy fitzwilliam", NameFiling::sortName(locale: 'en', family: "D'Arcy", given: 'Fitzwilliam', additional: null));
    }

    #[Test]
    public function it_skips_a_spanish_preposition_and_keeps_an_article_alone(): void
    {
        $this->assertStringStartsWith('cruz', NameFiling::sortName(locale: 'es_ES', family: 'de la Cruz', given: 'Juana', additional: null));
        $this->assertStringStartsWith('la fuente', NameFiling::sortName(locale: 'es_ES', family: 'La Fuente', given: 'Pedro', additional: null));
    }

    #[Test]
    public function it_skips_a_french_preposition_elided_or_not_and_keeps_an_article(): void
    {
        $this->assertStringStartsWith('gaulle', NameFiling::sortName(locale: 'fr_FR', family: 'de Gaulle', given: 'Charles', additional: null));
        $this->assertStringStartsWith('le pen', NameFiling::sortName(locale: 'fr_FR', family: 'Le Pen', given: 'Marine', additional: null));
        $this->assertStringStartsWith('aubigné', NameFiling::sortName(locale: 'fr_FR', family: "d'Aubigné", given: 'Agrippa', additional: null));
        $this->assertStringStartsWith('aubigné', NameFiling::sortName(locale: 'fr_FR', family: "d\u{2019}Aubigné", given: 'Agrippa', additional: null));
        $this->assertStringStartsWith('dupont', NameFiling::sortName(locale: 'fr_FR', family: 'Dupont', given: 'Jean', additional: null));
    }

    #[Test]
    public function it_skips_a_german_preposition_and_keeps_an_article(): void
    {
        $this->assertStringStartsWith('leyen', NameFiling::sortName(locale: 'de_DE', family: 'von der Leyen', given: 'Ursula', additional: null));
        $this->assertStringStartsWith('zur linde', NameFiling::sortName(locale: 'de_DE', family: 'Zur Linde', given: 'Otto', additional: null));
    }

    #[Test]
    public function it_files_a_malaysian_name_under_the_given_name_and_ignores_the_filial_particle(): void
    {
        $this->assertSame('zaharah nawawi binti', NameFiling::sortName(locale: 'ms_MY', family: 'binti Nawawi', given: 'Zaharah', additional: null));
        $this->assertSame('shahnon sidek bin', NameFiling::sortName(locale: 'ms_MY', family: 'Bin Sidek', given: 'Shahnon', additional: null));
        $this->assertSame('ramli abdullah b.', NameFiling::sortName(locale: 'ms_MY', family: 'b. Abdullah', given: 'Ramli', additional: null));
        $this->assertSame('siti aishah mohd. arshad bt.', NameFiling::sortName(locale: 'ms_MY', family: 'bt. Mohd. Arshad', given: 'Siti Aishah', additional: null));
        $this->assertSame('malathi manoharan d/o', NameFiling::sortName(locale: 'ms_MY', family: 'd/o Manoharan', given: 'Malathi', additional: null));
        $this->assertSame('kanang langkau anak', NameFiling::sortName(locale: 'ms_MY', family: 'anak Langkau', given: 'Kanang', additional: null));
        $this->assertSame('ahmad shah ibni sultan abu bakar', NameFiling::sortName(locale: 'ms_MY', family: 'ibni Sultan Abu Bakar', given: 'Ahmad Shah', additional: null));
        $this->assertSame('zainal binjai', NameFiling::sortName(locale: 'ms_MY', family: 'Binjai', given: 'Zainal', additional: null));
        $this->assertSame('ahmad bin abdullah', NameFiling::sortName(locale: 'ms_MY', family: 'Abdullah', given: 'Ahmad', additional: 'bin'));
    }

    #[Test]
    public function it_skips_a_portuguese_preposition(): void
    {
        $this->assertStringStartsWith('santos', NameFiling::sortName(locale: 'pt_PT', family: 'dos Santos', given: 'João', additional: null));
        $this->assertStringStartsWith('santos', NameFiling::sortName(locale: 'pt_BR', family: 'dos Santos', given: 'João', additional: null));
    }

    #[Test]
    public function it_files_a_name_family_first_then_given_then_additional(): void
    {
        $this->assertSame('scott michael gary', NameFiling::sortName(locale: 'en', family: 'Scott', given: 'Michael', additional: 'Gary'));
    }

    #[Test]
    public function it_files_a_name_without_parts_under_the_fallback(): void
    {
        $this->assertSame('the scranton strangler', NameFiling::sortName(locale: 'en', family: null, given: '', additional: null, fallback: 'The Scranton Strangler'));
    }

    #[Test]
    public function it_files_a_name_holding_nothing_under_an_empty_string(): void
    {
        $this->assertSame('', NameFiling::sortName(locale: 'en', family: null, given: null, additional: null));
    }

    #[Test]
    public function it_cuts_a_name_to_the_length_the_column_holds(): void
    {
        $sortName = NameFiling::sortName(locale: 'en', family: str_repeat('a', 600), given: 'Kevin', additional: null);

        $this->assertSame(511, mb_strlen($sortName));
    }
}
