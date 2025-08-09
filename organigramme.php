<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Outil de Gestion des Ressources Humaines</title>
    <link rel="stylesheet" href="organigramme.css">
</head>
<body>
    <div class="sidebar">
         <img src="image/genius.jpg" alt="WebGram"class="logo">
        <ul class="menu">
            <li>Tableau de bord</li>
            <li class="active">Organigramme</li>
            
             <li><span></span> Abscence</li>
             <li><span></span> Recrutement</li>
             <li><span></span> Evaluation</li>
            <li><span></span> Agenda</li>
             <li><span></span> Parametrage</li>
             <li><span></span> Securiter</li>
     
        </ul>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <div class="exercice">
                <label for="exercice">Exercice</label>
                <select id="exercice">
                    <option>2023</option>
                    <option>2024 </option>  
                    <option>2025</option>
                </select>
            </div>
            <div class="stats">
                <button>⧉ Dossiers <span>100</span></button>
                <button>📊 Analyse <span>20</span></button>
                <button>👤 Agents <span>150</span></button>
                <button>★ Nouveaux <span>8</span></button>
            </div>
        </div>
        
        <div class="content">
            <h2>Organigramme</h2>
            <div class="grid-container">
                <div class="structures">
                    <h3>Structures</h3>
                    <ul>
                        <li>Conseil Général</li>
                        <li>Contrôle Général</li>
                        <li>Secrétariat Général</li>
                        <li>Direction des Ressources Humaines</li>
                        <li>Direction des Systèmes d'Information</li>
                    </ul>
                </div>
                <div class="personnel">
                    <table>
                        <thead>
                            <tr>
                                <th>Prénom & Nom</th>
                                <th>Mat.</th>
                                <th>Fonction</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Seydina NGOM</td>
                                <td>548277L</td>
                                <td>Analyste de crédit</td>
                                <td><button>✏</button><button>🗑</button></td>
                            </tr>
                            <tr>
                                <td>Maimouna TRAORE</td>
                                <td>548277L</td>
                                <td>Analyste financier</td>
                                <td><button>✏</button><button>🗑</button></td>
                            </tr>
                            <tr>
                                <td>Aissatou DIALLO</td>
                                <td>548277L</td>
                                <td>Assistante comptable</td>
                                <td><button>✏</button><button>🗑</button></td>
                            </tr>
                            <!-- Ajoute d'autres lignes ici -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
