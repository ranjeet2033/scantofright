@extends('layouts.app')

@section('title', 'Global Transit Hubs & Port Networks')

@section('content')
<style>
    .network-banner {
        background: var(--primary-color, #0f172a);
        color: white;
        text-align: center;
        padding: 60px 20px 80px;
    }
    .network-banner h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    .network-banner p {
        font-size: 1.1rem;
        opacity: 0.8;
    }
    
    .directory-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 50px;
    }

    /* Search Bar */
    .directory-search {
        max-width: 600px;
        margin: -30px auto 40px;
        position: relative;
        background: white;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .directory-search input {
        width: 100%;
        border-radius: 50px;
        padding: 15px 50px 15px 30px;
        border: 1px solid #e2e8f0;
        font-size: 1.1rem;
        outline: none;
        box-sizing: border-box;
    }
    .directory-search i {
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.2rem;
    }

    /* Custom Tabs */
    .s2f-tabs {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 40px;
        list-style: none;
        padding: 0;
    }
    .s2f-tabs button {
        padding: 12px 25px;
        border: 2px solid var(--primary-color, #0f172a);
        background: transparent;
        color: var(--primary-color, #0f172a);
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .s2f-tabs button:hover {
        background: #f1f5f9;
    }
    .s2f-tabs button.active {
        background: var(--primary-color, #0f172a);
        color: white;
    }
    
    .s2f-tab-content {
        display: none;
    }
    .s2f-tab-content.active {
        display: block;
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Region Header */
    .region-header {
        background: #f8fafc;
        padding: 15px 20px;
        border-left: 5px solid var(--accent, #e15f41);
        font-weight: 700;
        font-size: 1.1rem;
        margin-top: 30px;
        margin-bottom: 15px;
        border-radius: 0 8px 8px 0;
        color: var(--primary-color, #0f172a);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Tables */
    .s2f-table-wrapper {
        overflow-x: auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }
    .s2f-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    .s2f-table th, .s2f-table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        font-size: 0.95rem;
    }
    .s2f-table th {
        background: #f1f5f9;
        font-weight: 600;
        color: #334155;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .s2f-table tr:last-child td {
        border-bottom: none;
    }
    .s2f-table tbody tr:hover {
        background: #f8fafc;
    }
    .country-col {
        font-weight: 600;
        color: #0f172a;
        width: 25%;
    }

    /* Grid for Coastal */
    .coastal-intro {
        text-align: center;
        background: #f8fafc;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        border: 1px solid #e2e8f0;
    }
    .coastal-intro h3 { margin-bottom: 10px; color: var(--primary-color, #0f172a); }
    
    .s2f-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }
    .coastal-card {
        background: white;
        padding: 25px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s;
        height: 100%;
        box-sizing: border-box;
    }
    .coastal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        border-color: var(--accent, #e15f41);
    }
    .coastal-card h4 {
        margin: 0 0 10px 0;
        font-size: 1.2rem;
        color: var(--primary-color, #0f172a);
    }
    .coastal-card p {
        margin: 0;
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.5;
    }
</style>

<div class="network-banner">
    <h1><i class="fas fa-globe-americas" style="margin-right:10px;"></i>Global Transit Hubs & Port Networks</h1>
    <p>Explore our comprehensive global network of Seaports, Airports, and ICDs</p>
</div>

<div class="directory-container">
    
    <!-- Search Bar -->
    <div class="directory-search">
        <input type="text" id="searchInput" placeholder="Search for a country, port, or code..." onkeyup="filterDirectory()">
        <i class="fas fa-search"></i>
    </div>

    <!-- Custom Tabs -->
    <div class="s2f-tabs">
        <button class="active" onclick="openTab('world', this)"><i class="fas fa-globe-asia"></i> Worldwide Directory</button>
        <button onclick="openTab('icd', this)"><i class="fas fa-train"></i> India ICDs</button>
        <button onclick="openTab('coastal', this)"><i class="fas fa-anchor"></i> Coastal Gateways</button>
    </div>

    <!-- Worldwide Directory Tab Content -->
    <div id="world" class="s2f-tab-content active">
        
        <!-- Europe -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-euro-sign"></i> Europe</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">Ireland</td><td>Bantry Bay, Drgedha, Dublin, Dun Laoghaire, Dundalk, Greenore, New Ross Port</td></tr>
                        <tr><td class="country-col">UK</td><td>Felixstowe, London, Southampton, Immingham, Liverpool</td></tr>
                        <tr><td class="country-col">Portugal</td><td>Aveiro, Duoro, Leixoes, Lisbon, Setubal, Sines</td></tr>
                        <tr><td class="country-col">Spain</td><td>Algeciras, Valencia, Barcelona, Bilbao, Castellon</td></tr>
                        <tr><td class="country-col">France</td><td>Marseille, Dunkirk, Brest, Le Havre, Calais, Caen, Lorient, Cherbourg</td></tr>
                        <tr><td class="country-col">Belgium</td><td>Antwerp, Ghent, Ostend, Bruges-Zeebruge</td></tr>
                        <tr><td class="country-col">Netherlands</td><td>Rotterdam, Amsterdam, Alkmaar, Breskens, Den Helder, Dordrecht, Harlingen, Moerdijk</td></tr>
                        <tr><td class="country-col">Germany</td><td>Hamburg, Bremen, Ageo Theodoroi, Berlin, Bonn, Cruxhaven</td></tr>
                        <tr><td class="country-col">Denmark</td><td>Port of Copenhagen</td></tr>
                        <tr><td class="country-col">Norway</td><td>Tromso, Narvik, Bodo, Bergen, Haugesund, Stavanger, Oslo, Drammen</td></tr>
                        <tr><td class="country-col">Sweden</td><td>Borgholm, Gothenburg, Stockholm</td></tr>
                        <tr><td class="country-col">Finland</td><td>Port of Helsinki</td></tr>
                        <tr><td class="country-col">Italy</td><td>Gioia Tauro</td></tr>
                        <tr><td class="country-col">Croatia</td><td>Dubrovnik</td></tr>
                        <tr><td class="country-col">Albania</td><td>Schenjin, Himara, Saranda</td></tr>
                        <tr><td class="country-col">Greece</td><td>Port of Korfu, Port of Kavala, Port of Alexandroupoli, Port of Volos, Port of Heraklion, Port of Rhodes, Port of Rafina, Port of Igoumenitsa</td></tr>
                        <tr><td class="country-col">Bulgaria</td><td>Bourgas, Varna, Sofia</td></tr>
                        <tr><td class="country-col">Slovenia</td><td>Port of Koper</td></tr>
                        <tr><td class="country-col">Romania</td><td>Constanza, Basarabi, Tulcea, Midia, Sulina, Magnalia, Medgidia</td></tr>
                        <tr><td class="country-col">Ukraine</td><td>Port of Kornomorsk, Port of Odessa, Port of Yuzhny, Port of Olvia</td></tr>
                        <tr><td class="country-col">Georgia</td><td>Batumi Port, Poti Port, Kulevi Port, Anaklia Port</td></tr>
                        <tr><td class="country-col">Russia</td><td>St Petersburg, Port of Novorosissysk, Port of Kaliningrad, Port of Murmansk</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- South-East Asia -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-map-marked-alt"></i> South-East Asia</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">Myanmar</td><td>Port of Yangon, Sittwe Port, Thilawa Port</td></tr>
                        <tr><td class="country-col">Cambodia</td><td>Sihanoukville, Koh Kong</td></tr>
                        <tr><td class="country-col">Vietnam</td><td>Haiphong, Danang, Qui Nhon, Ho Chi Minh City</td></tr>
                        <tr><td class="country-col">Thailand</td><td>Bangkok, Laem Chabang, Sriracha Port, Dawei Port, Phuket Port, Krabi Port</td></tr>
                        <tr><td class="country-col">Brunei</td><td>Muara Port</td></tr>
                        <tr><td class="country-col">Singapore</td><td>Port of Singapore</td></tr>
                        <tr><td class="country-col">Malaysia</td><td>Port Klang, Johor Bahru, Kota Bahru, Kuantan Port, Tanjung Pelepas, Bintulu Port, Kemaman Port, Sabah Port</td></tr>
                        <tr><td class="country-col">Philippines</td><td>Port of Cebu, Port of Manila, Port of Subik, Port of Cagayan de Oro, Batangas International Port</td></tr>
                        <tr><td class="country-col">East Timor</td><td>Dili Port</td></tr>
                        <tr><td class="country-col">Indonesia</td><td>Tanjung Priok, Surabaya, Kalimantan</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Indian Subcontinent -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-om"></i> Indian Subcontinent</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">India</td><td>Kandla, Mumbai, JNPT, Mormugao, New Mangalore, Cochin, Tuticorin, Chennai, Ennore, Vizag, Paradip, Kolkata, Haldia, Port Blair</td></tr>
                        <tr><td class="country-col">Pakistan</td><td>Karachi Port, Mohammad Bin Qasim Port, Gwadar Port</td></tr>
                        <tr><td class="country-col">Bangladesh</td><td>Chittagong Port, Matarbari Port, Payla Port, Mongola Port</td></tr>
                        <tr><td class="country-col">Maldives</td><td>Male Port</td></tr>
                        <tr><td class="country-col">Sri Lanka</td><td>Colombo Port, Hambantota Port, Galle Port, Tricomalee Port</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Middle East -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-mosque"></i> Middle East</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">United Arab Emirates (UAE)</td><td>Jebel Ali, Khalifa Port (Abu Dhabi), Port Khalid (Sharjah), Ajman, Fujairah, Khorfakkan, Port Rashid (Dubai)</td></tr>
                        <tr><td class="country-col">Oman</td><td>Ad Duqm, Khasab Port, Salalah, Sohar, Sultan Qaboos Port</td></tr>
                        <tr><td class="country-col">Yemen</td><td>Port of Aden, Al Hudaydah, Saleef, Al Makha, Ash Shihr, Mukalla</td></tr>
                        <tr><td class="country-col">Saudi Arabia</td><td>Jeddah, Dammam, Yanbu, Jubail, Gizan, Ras al Mishab, Ras al Ghar, Ras Tanura, Dhuba</td></tr>
                        <tr><td class="country-col">Bahrain</td><td>Port of Manama, Port of Khalifa Bin Salman, Port of Mina Salman, Port of Muharraq, Port of Sitra</td></tr>
                        <tr><td class="country-col">Qatar</td><td>Al Shaheen, Al Udeid, Doha, Halul, Hanna, Port Hamad, Qapco, Qchem, Ras Laffan, Umm Said</td></tr>
                        <tr><td class="country-col">Kuwait</td><td>Shuwaikh Port, Shuaiba Port</td></tr>
                        <tr><td class="country-col">Lebanon</td><td>Port of Beirut, Port of Amchit, Port of Chekka, Port of Jieh, Port of Jounieh, Port of Selaata, Port of Saida, Port of Tyrus, Port of Tripoli</td></tr>
                        <tr><td class="country-col">Israel</td><td>Port of Haifa, Port of Eilat, Port of Ashdod</td></tr>
                        <tr><td class="country-col">Syria</td><td>Baniyas, Borj/Burj Islam, Latakia, Tartous/Tartus</td></tr>
                        <tr><td class="country-col">Iraq</td><td>Abu Florus Port, Umm Qasr, Basrah/Bassorah, Al Faw, Khor Al Zubair, Khor Al Amaya</td></tr>
                        <tr><td class="country-col">Iran</td><td>Bandar Abbas, Bandar-e-Anzali, Bandar-e-Emam Khomeini, Assaluyeh (Busshehr), Chabahar</td></tr>
                        <tr><td class="country-col">Egypt</td><td>Alexandria, Port Said (Suez Canal), Damietta</td></tr>
                        <tr><td class="country-col">Cyprus</td><td>Limassol, Famagusta</td></tr>
                        <tr><td class="country-col">Turkey</td><td>Hydarpasa, Ambarli, Izmir, Mersin</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Far East -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-yin-yang"></i> Far East</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">China</td><td>Shanghai, Shenzhen, Ningbo, Guangzhou, Qingdao, Tianjin, Dalian, Xiamen, Yingkou</td></tr>
                        <tr><td class="country-col">Japan</td><td>Tokyo, Nagoya, Osaka, Kobe, Kitakiyushu, Hakata, Shimizu, Kawasaki, Port of Chiba, Shimonoseki, Sendai, Yokkaichi, Naha, Ishinomaki</td></tr>
                        <tr><td class="country-col">Korea</td><td>Busan, Gwangyang, Incheon, Ulsan, Pyeongtaek, Onsan, Pyeongchangun, Sangamdong, Namwon</td></tr>
                        <tr><td class="country-col">Hong Kong</td><td>Port of Hong Kong, Da Chan Bay</td></tr>
                        <tr><td class="country-col">Taiwan</td><td>Port of Kaohsiung</td></tr>
                        <tr><td class="country-col">Macau</td><td>Port of Macau</td></tr>
                        <tr><td class="country-col">Russia (Siberia)</td><td>Vostochny, Vladivostok</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Africa -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-paw"></i> Africa</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">Morocco</td><td>Port of Saidia, Port of Nador, Port of Tanger, Port of Casablanca</td></tr>
                        <tr><td class="country-col">Western Sahara</td><td>Cabo Bojador, Layounne, Ad Dakhla</td></tr>
                        <tr><td class="country-col">Mauritania</td><td>Nouakchott, Nouadhibou</td></tr>
                        <tr><td class="country-col">Senegal</td><td>Port of Dakar, Port of Saint Louis, Port of Kaolack, Port of Ziguinchor</td></tr>
                        <tr><td class="country-col">Gambia</td><td>Port of Banjul</td></tr>
                        <tr><td class="country-col">Guinea Bissau</td><td>Port of Bissau/Porto Pidjiguiti</td></tr>
                        <tr><td class="country-col">Guinea</td><td>Port de Conakry</td></tr>
                        <tr><td class="country-col">Sierra Leone</td><td>Port of Pepel, Port of Bonthe, Port of Freetown, Sherbro Island</td></tr>
                        <tr><td class="country-col">Liberia</td><td>Port of Harper, Port of Greenville, Port of Buchanan, Free Port of Monrovia</td></tr>
                        <tr><td class="country-col">Ivory Coast</td><td>Port of Abidjan, Port of San Pedro, Port of Sassandra, Port of Locodjo</td></tr>
                        <tr><td class="country-col">Ghana</td><td>Accra, Saltpond, Sekondi, Takoradi, Tema</td></tr>
                        <tr><td class="country-col">Togo</td><td>Kpeme, Lome</td></tr>
                        <tr><td class="country-col">Benin</td><td>Cotonou, Bohicon, Glazoue, Porto Novo</td></tr>
                        <tr><td class="country-col">Nigeria</td><td>Lagos Port, Calabar Port, Delta Port, Port Harcourt, Port Onne</td></tr>
                        <tr><td class="country-col">Cameroon</td><td>Port of Douala, Port of Kribi, Port of Limbe, Port of Tiko</td></tr>
                        <tr><td class="country-col">Equatorial Guinea</td><td>Port of Malabo, Puerto Macias, Port of Luba, Puerto Iradier</td></tr>
                        <tr><td class="country-col">Gabon</td><td>Port of Libreville, Port of Owendo, Port of Mayumba, Port of Nyanga, Cap Lopez</td></tr>
                        <tr><td class="country-col">Congo</td><td>Pointe Noire</td></tr>
                        <tr><td class="country-col">Zaire (DRC)</td><td>Likasi, Matadi, Boma, Kipushi</td></tr>
                        <tr><td class="country-col">Angola</td><td>Namibe, Benguela, Luanda, Porto Amboim</td></tr>
                        <tr><td class="country-col">Namibia</td><td>Walvis Bay, Luderitz</td></tr>
                        <tr><td class="country-col">South Africa</td><td>Port of Durban, Port of East London, Port of Mossel Bay, Port Elizabeth, Port of Ngqura, Port of Richards Bay</td></tr>
                        <tr><td class="country-col">Mozambique</td><td>Port of Maputo, Port of Beira, Port of Nacala</td></tr>
                        <tr><td class="country-col">Tanzania</td><td>Dar es Salaam, Mtwara, Tanga</td></tr>
                        <tr><td class="country-col">Kenya</td><td>Port of Shimoni, Port of Mombasa, Port of Kiunga, Port Reitz, Port Tudor, Port of Funzi, Port of Mbaraki</td></tr>
                        <tr><td class="country-col">Algeria</td><td>Algiers, Annaba, Oran, Skikda, Bejaia, Mostaganem</td></tr>
                        <tr><td class="country-col">Somalia</td><td>Mogadishu, Kismayo, Merka, El Ma'an, Berbera (Somaliland), Bossasso (Puntland)</td></tr>
                        <tr><td class="country-col">Djibouti</td><td>Port of Djibouti</td></tr>
                        <tr><td class="country-col">Eritrea</td><td>Assab, Massawa</td></tr>
                        <tr><td class="country-col">Sudan</td><td>Al Khair, Osman Digna, El Zubir, Port Sudan</td></tr>
                        <tr><td class="country-col">Libya</td><td>Abu Kammash Port, Benghazi Port, Darna Port, Elbrega Port, Koms Port, Qasr Ahmed Port</td></tr>
                        <tr><td class="country-col">Tunisia</td><td>Tunis, Sfax, La Goulette, Gabes, Tabarka, La Skkhirra, Port of Rades</td></tr>
                        <tr><td class="country-col">Madagascar</td><td>Toamasina, Antsiranana, Nosy Be, Mahajanga, Toliara, Antalaha, Port St. Louis</td></tr>
                        <tr><td class="country-col">Mauritius</td><td>Port Louis</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- South & Central America -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-tree"></i> South & Central America</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">Mexico</td><td>Veracruz, Manzanillo, Lazaro Cardenas, Altamira, Entenada</td></tr>
                        <tr><td class="country-col">Guatemala</td><td>Champerico, Puerto Barrios, Puerto Quetzal, San Jose, San Tomas de Castillo, San Tomas de Santo</td></tr>
                        <tr><td class="country-col">Nicaragua</td><td>Blue Fields, Corinto, El Bluff, El Rama, Port of Cabezas, Port of Sandino, Port of San Juan del Sur</td></tr>
                        <tr><td class="country-col">Cuba</td><td>Havana Port, Port Mariel, Port Santiago</td></tr>
                        <tr><td class="country-col">Costa Rica</td><td>Caldera, Golfito, Golo Dulce, Puerto Limon, Puerto Moin, Puntarenas, Quepos</td></tr>
                        <tr><td class="country-col">Panama</td><td>Rambalo, Chiriquis Grande, Bocas del Toro</td></tr>
                        <tr><td class="country-col">Colombia</td><td>Port of Barranquilla, Port of Cartagena, Port of Santa Marta, Port of Tumaco, Port of Buenaventura</td></tr>
                        <tr><td class="country-col">Ecuador</td><td>Caraquez, Port of San Lorenzo, Port Salinas</td></tr>
                        <tr><td class="country-col">Venezuela</td><td>La Salina, Bajo Grande, El Tablazo, Puerto Miranda, Amuay, Cardon, El Palito</td></tr>
                        <tr><td class="country-col">Guyana</td><td>Georgetown, Mckenzie</td></tr>
                        <tr><td class="country-col">Suriname</td><td>Smalkalden Harbour, Port of Paramaribo, Paranam Harbour, Port of Moengo, Port of Wageningen, Port of Nieuw Nickerie</td></tr>
                        <tr><td class="country-col">French Guiana</td><td>Cayenne, Degrad des Cannes, Kourou, St Laurent du Maroni</td></tr>
                        <tr><td class="country-col">Brazil</td><td>Port of Itajai, Port of Manaus, Port of Natal, Port of Paranagua, Port of Pecem, Port of Porto Alegere, Rio de Janeiro, Rio Grande, Santos</td></tr>
                        <tr><td class="country-col">Chile</td><td>Port of Valparaiso, Port of San Antonio, Port of Punta Arenas, Port of Iquique, Port of Arica</td></tr>
                        <tr><td class="country-col">Uruguay</td><td>Montevideo, Juan Lacaze, Zoa Franca Punta Pereira, Nueva Plamira, Fray Bentos, M'Bopicua, Paysandu</td></tr>
                        <tr><td class="country-col">Peru</td><td>Callao Port, Paita Port, Matarani Port, Talara Port, Salaverry Port</td></tr>
                        <tr><td class="country-col">Argentina</td><td>Bahia Blanca, La Plata, Punta Colarada, Ushuaia, Buenos Aires</td></tr>
                        <tr><td class="country-col">Paraguay</td><td>Viletta, Ascunion, Encarnacion, San Antonio</td></tr>
                        <tr><td class="country-col">El Salvador</td><td>Acajutla</td></tr>
                        <tr><td class="country-col">Honduras</td><td>Port of Puerto Cortes, Port of Tela, Port of Puerto Castilla, Port of La Ceiba, Port of San Lorenzo</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- North America -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-flag-usa"></i> North America</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">United States of America (USA)</td><td>Port of Los Angeles, Port of Long Beach, Port of Savannah, Port of Brunswick, Port of Seattle, Port of Tacoma, Alaska Port, Port of Virginia, Port of Houston, Port of Charleston, Port of Georgetown, Port of Oakland, Port of Miami, Port of Newark, Port of New York</td></tr>
                        <tr><td class="country-col">Canada</td><td>Port of Vancouver, Port of Halifax, Port of Montreal, Port of Saint John, Port of Prince Rupert</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Oceania -->
        <div class="region-section">
            <div class="region-header"><i class="fas fa-water"></i> Oceania</div>
            <div class="s2f-table-wrapper">
                <table class="s2f-table">
                    <thead><tr><th class="country-col">Country</th><th>Ports</th></tr></thead>
                    <tbody>
                        <tr><td class="country-col">Australia</td><td>Port of Brisbane, Port of Sydney, Port of Melbourne, Port of Darwin, Port of Freemantle, Port of Hedland, Port of Dampier, Port of Newcastle, Port of Adelaide</td></tr>
                        <tr><td class="country-col">New Zealand</td><td>Port of Tauranga, Port of Wellington, Port of Auckland, Napier Port, Lyttleton Port</td></tr>
                        <tr><td class="country-col">Papua New Guinea</td><td>Buka, Lae, Madang, Kieta, Port Moresby, Rabaul</td></tr>
                        <tr><td class="country-col">Tonga</td><td>Port of Nuku'alofa</td></tr>
                        <tr><td class="country-col">Kiribati</td><td>Port of English Harbour, Port of Butaritari, Christmas Island</td></tr>
                        <tr><td class="country-col">Marshall Islands</td><td>Port of Delap, Port of Uliga</td></tr>
                        <tr><td class="country-col">Micronesia</td><td>Pohnpei, Chuuk, Yap, Kosrae</td></tr>
                        <tr><td class="country-col">Nauru</td><td>Ocean Island</td></tr>
                        <tr><td class="country-col">Palau</td><td>Port of Palau</td></tr>
                        <tr><td class="country-col">Samoa</td><td>Apia, Pago Pago</td></tr>
                        <tr><td class="country-col">Solomon Islands</td><td>Port of Honiara, Port of Noro</td></tr>
                        <tr><td class="country-col">Tuvalu</td><td>Port of Funafati</td></tr>
                        <tr><td class="country-col">Vanuatu</td><td>Sola, Luganville, Port Vila, Lenakel</td></tr>
                        <tr><td class="country-col">Cook Islands</td><td>Port of Avatiu, Port of Arutanga</td></tr>
                        <tr><td class="country-col">Niue</td><td>Port of Alofi</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- India ICDs Tab Content -->
    <div id="icd" class="s2f-tab-content">
        <div class="s2f-table-wrapper" style="max-height: 800px; overflow-y: auto;">
            <table class="s2f-table">
                <thead style="position: sticky; top: 0; background: #f1f5f9; z-index: 1;">
                    <tr>
                        <th style="width: 15%">Port Code</th>
                        <th style="width: 25%">ISO Code</th>
                        <th>Port Name</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>AGR</td><td>INAGR</td><td>ICD AGRA</td></tr>
                    <tr><td>AKV</td><td>INAKV</td><td>ICD ANKLESHWAR</td></tr>
                    <tr><td>ALP</td><td>INALP</td><td>ALL CARGO LOGISTICS PARK</td></tr>
                    <tr><td>AMD</td><td>INAMD</td><td>AHMEDABAD</td></tr>
                    <tr><td>BAW</td><td>INBAW</td><td>BAWAL</td></tr>
                    <tr><td>BDM</td><td>INBDM</td><td>ICD PANCHI GUJRAN/SONEPAT</td></tr>
                    <tr><td>BFR</td><td>INBFR</td><td>GRFL ICD,BALLABHGARH</td></tr>
                    <tr><td>BLR</td><td>INBLR</td><td>ICD BANGALORE</td></tr>
                    <tr><td>BOK</td><td>INBOK</td><td>BORKHEDI ICD/ NAGPUR</td></tr>
                    <tr><td>BRC</td><td>INBRC</td><td>ICD BARODA,DASHRATH</td></tr>
                    <tr><td>BSL</td><td>INBSL</td><td>ICD BHUSAWAL</td></tr>
                    <tr><td>BVC</td><td>INBVC</td><td>ICD BALLABHGARH</td></tr>
                    <tr><td>CHJ</td><td>INCHJ</td><td>WWIL ICD / WARDHA</td></tr>
                    <tr><td>CPC</td><td>INCPC</td><td>CCLP DADRI</td></tr>
                    <tr><td>CPR</td><td>INCPR</td><td>CHAWAPAYAL ICD</td></tr>
                    <tr><td>DDL</td><td>INDDL</td><td>PSWC ICD/DHANDARI KALAN</td></tr>
                    <tr><td>DHA</td><td>INDHA</td><td>ICD DHANNAD</td></tr>
                    <tr><td>DRI</td><td>INDRI</td><td>ICD DADRI</td></tr>
                    <tr><td>DWN</td><td>INDWN</td><td>SAMALKHA ICD/PANIPAT</td></tr>
                    <tr><td>FBD</td><td>INFBD</td><td>ICD FARIDABAD</td></tr>
                    <tr><td>GHR</td><td>INGHR</td><td>GARHI HARSARU,GURGAON</td></tr>
                    <tr><td>HYD</td><td>INHYD</td><td>ICD HYDERABAD</td></tr>
                    <tr><td>IGU</td><td>INIGU</td><td>ICD IRRUGUR</td></tr>
                    <tr><td>JAI</td><td>INJAI</td><td>ICD JAIPUR</td></tr>
                    <tr><td>JDH</td><td>INJDH</td><td>ICD JODHPUR</td></tr>
                    <tr><td>JKA</td><td>INJKA</td><td>SACHANA ICD/VIRAMGAM</td></tr>
                    <tr><td>KKU</td><td>INKKU</td><td>JAIPUR-KANAKPURA</td></tr>
                    <tr><td>KNU</td><td>INKNU</td><td>ICD KANPUR</td></tr>
                    <tr><td>KPK</td><td>INKPK</td><td>CONCOR ICD/ MIHAN</td></tr>
                    <tr><td>LGD</td><td>INDRI</td><td>ALBATROSS CFS</td></tr>
                    <tr><td>LNI</td><td>INLNI</td><td>ICD LONI</td></tr>
                    <tr><td>LUH</td><td>INLUH</td><td>ICD LUDHIANA</td></tr>
                    <tr><td>MDP</td><td>INMCT</td><td>ICD MANDIDEEP</td></tr>
                    <tr><td>MOR</td><td>INMOR</td><td>ICD MORADABAD</td></tr>
                    <tr><td>MPR</td><td>INMPR</td><td>ICD MALANPUR</td></tr>
                    <tr><td>MUL</td><td>INMUL</td><td>MULUND CFS</td></tr>
                    <tr><td>MWA</td><td>INMWA</td><td>MALIWADA</td></tr>
                    <tr><td>NAG</td><td>INNAG</td><td>ICD NAGPUR</td></tr>
                    <tr><td>PAP</td><td>INPAP</td><td>ICD PATPARGANJ</td></tr>
                    <tr><td>PIR</td><td>INPIR</td><td>ICD TIHI</td></tr>
                    <tr><td>PLI</td><td>INPLI</td><td>ICD PATLI</td></tr>
                    <tr><td>PNK</td><td>INPNK</td><td>ICD PANKI</td></tr>
                    <tr><td>PRK</td><td>INPRK</td><td>POWARKHEDA ICD/ HOSHANGAB</td></tr>
                    <tr><td>PWL</td><td>INPWL</td><td>PALWAL ICD</td></tr>
                    <tr><td>QRP</td><td>INQRP</td><td>ADANI ICD/KILA RAIPUR</td></tr>
                    <tr><td>REW</td><td>INREW</td><td>ICD REWARI</td></tr>
                    <tr><td>RTM</td><td>INRTM</td><td>ICD RATLAM</td></tr>
                    <tr><td>SAJ</td><td>INSAJ</td><td>NAVKAR ICD/UMBERGAON</td></tr>
                    <tr><td>SAU</td><td>INSAU</td><td>ICD SANAND</td></tr>
                    <tr><td>SGF</td><td>INSGF</td><td>ICD(GRFL)SAHNEWAL LUDHIANA</td></tr>
                    <tr><td>SKD</td><td>INSKD</td><td>KALINGANAGAR ICD</td></tr>
                    <tr><td>SNI</td><td>INSNI</td><td>KANECH ICD/SANEWAL</td></tr>
                    <tr><td>STT</td><td>INSTT</td><td>STAR TRACK TERMINALS PVT.</td></tr>
                    <tr><td>TDE</td><td>INTDE</td><td>ICD THUDIYALLUR</td></tr>
                    <tr><td>TKD</td><td>INTKD</td><td>ICD TUGLAKABAD</td></tr>
                    <tr><td>TLG</td><td>INTLG</td><td>ICD TALEGAON</td></tr>
                    <tr><td>TRP</td><td>INTRP</td><td>ICD TARAPUR</td></tr>
                    <tr><td>TUP</td><td>INTUP</td><td>TIRUPPUR</td></tr>
                    <tr><td>VAL</td><td>INVAL</td><td>ICD VALVADA</td></tr>
                    <tr><td>BIR</td><td>NPBIR</td><td>BIRATNAGAR(NEPAL)</td></tr>
                    <tr><td>BRG</td><td>NPBRG</td><td>BIRGUNJ(NEPAL)</td></tr>
                    <tr><td>KTM</td><td>NPKTM</td><td>KATHMANDU(NEPAL)</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Coastal Gateways Tab Content -->
    <div id="coastal" class="s2f-tab-content">
        <div class="coastal-intro">
            <h3><i class="fas fa-ship"></i> Coastal Seaports Gateway</h3>
            <p>Direct cargo consolidation, container handling, and customs staging at the world's primary seaports</p>
        </div>
        
        <div class="s2f-grid" id="coastalCards">
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇿🇦</span> Port of Durban (ZA)</h4>
                <p>Primary gateway container staging for South Africa & landlocked corridors.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇲🇿</span> Port of Beira (MZ)</h4>
                <p>Central corridor access gate for Zimbabwe and Malawi.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇰🇪</span> Port of Mombasa (KE)</h4>
                <p>East African gateway feeding the Mombasa-Kampala corridor.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇨🇳</span> Port of Tianjin (CN)</h4>
                <p>Deepwater interface dispatching sea-to-rail block trains to Mongolia.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇨🇳</span> Port of Shanghai (CN)</h4>
                <p>Global logistics port dispatching daily liner cargo services.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇳🇱</span> Port of Rotterdam (NL)</h4>
                <p>Major European container port handling bulk ocean transits.</p>
            </div>
            <div class="coastal-card coastal-searchable">
                <h4><span class="flag-icon">🇸🇬</span> Port of Singapore (SG)</h4>
                <p>Prime transshipment hub connecting Asia-Pacific routes.</p>
            </div>
        </div>
    </div>

</div>

<script>
function openTab(tabId, btn) {
    // Hide all contents
    document.querySelectorAll('.s2f-tab-content').forEach(el => {
        el.classList.remove('active');
    });
    // Remove active class from buttons
    document.querySelectorAll('.s2f-tabs button').forEach(el => {
        el.classList.remove('active');
    });
    
    // Show requested content and activate button
    document.getElementById(tabId).classList.add('active');
    btn.classList.add('active');
}

function filterDirectory() {
    let input = document.getElementById("searchInput").value.toUpperCase();
    
    // Filter Tables (Worldwide & ICD)
    let tables = document.querySelectorAll(".s2f-table tbody");
    tables.forEach(tbody => {
        let rows = tbody.getElementsByTagName("tr");
        let hasVisibleRow = false;
        
        for (let i = 0; i < rows.length; i++) {
            let text = rows[i].textContent || rows[i].innerText;
            if (text.toUpperCase().indexOf(input) > -1) {
                rows[i].style.display = "";
                hasVisibleRow = true;
            } else {
                rows[i].style.display = "none";
            }
        }
        
        // Hide region sections if all rows are filtered out (for Worldwide tab)
        let regionSection = tbody.closest('.region-section');
        if (regionSection) {
            regionSection.style.display = hasVisibleRow ? "" : "none";
        }
    });

    // Filter Coastal Gateways Cards
    let coastalCards = document.querySelectorAll('.coastal-searchable');
    coastalCards.forEach(card => {
        let text = card.textContent || card.innerText;
        if (text.toUpperCase().indexOf(input) > -1) {
            card.style.display = "";
        } else {
            card.style.display = "none";
        }
    });
}
</script>
@endsection