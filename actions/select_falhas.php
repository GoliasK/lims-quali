<!-- 

Title: "Failure Analysis Test Report"

The task is to create a simple webpage for generating reports, which will later be transformed into PDFs. The page will serve to present client information in an expository manner.

For example, for the requester:  
```
$selector = "SELECT COD_CLIENT FROM failure_analysis WHERE id = $service_order ORDER BY version DESC LIMIT 1";
```
This implies that the supplier will be identified by the client code stored in the failure_analysis table in the reports database.

PHP Examples:
```php
// Establish connection to the 'registration' database
$servername = "localhost";
$username = "root";
$password = "";
$database = "records";

// Create connection to the 'records' database
$conn = new mysqli($servername, $username, $password, $database);
```

Database schema:

| Field            | Type          | Collation            | Attributes | Null | Default | Comments         | Extra | Action |
|------------------|---------------|----------------------|------------|------|---------|------------------|-------|--------|
| stateSql         | int(3)        |                      |            | No   | 0       |                  |       |        |
| CODE             | varchar(255)  | utf8mb4_general_ci   |            | No   |         |                  |       |        |
| CODE_CLIENT      | int(11)       |                      |            | No   |         |                  |       |        |
| version (Primary)| float         |                      |            | No   |         |                  |       |        |
| id               | int(11)       |                      |            | No   |         |                  |       |        |
| failure_analysis | int(13)       |                      | Yes        | NULL |         |                  |       |        |
| conclusion       | text          | utf8mb4_general_ci   |            | Yes  | NULL    |                  |       |        |
| comments         | text          | utf8mb4_general_ci   |            | Yes  | NULL    |                  |       |        |
| revision         | int(11)       |                      |            | No   | 0       |                  |       |        |

Explanation of fields:
- **stateSql**: This column will store the project state, starting as 0 when first accessed (not initiated), changing to 2 when either comments or conclusions are ready, and to 3 when the report is finalized.
- **CODE**: This column is responsible for storing the client's name.
- **CODE_CLIENT**: Refers to the client code.
- **version**: The primary key of this table, it's a way to identify the entry, granting access to any version of the registration.
- **id**: Represents the service orders (O.S.), essential for identification along with the version.
- **failure_analysis**: Stores the number of tests to be performed; at least one is required to access this page, and additional ones are attachments taken during the process.
- **conclusion**: The most important field for this specific scheme, as it stores the data in the database.
- **comments**: Similar to the previous field, it's a place to save code comments.

An example of a completed report (as shown in the Excel document):

Solicitor:  
Address:  
Identification Provided by the Requester:  
Sample:  
Material:  
Supplier:  
Requested Test(s)/Analysis(es): Tensile Test  
Results Obtained:  

Mechanical Properties  
| Property             | Ultimate Tensile Strength (MPa) | Yield Strength (MPa) | Elongation (%) | Reduction of Area (%) |
|----------------------|---------------------------------|----------------------|-----------------|-----------------------|
| Specified            | Minimum                         | Maximum              |                 |                       |
| Obtained             |                                 |                      |                 |                       |

Conclusion/Observation:  
Conclusion: The results obtained in the analysis are purely informative.

Comments: The results obtained in the test(s) and/or analysis(es) presented in this report have restricted significance and apply only to the tested/analyzed samples.

Equipment Used for Testing:  
Environmental Conditions of the Tests:  

- Universal Testing Machine EQ-QS: 006 Model: UPB-20  
Calibration Certificate No.:  
- Universal Caliper: EQ-QS: 008  
Calibration Certificate No.: 35929  
- Thermohygrometer EQ-QS: 012  
Calibration Certificate No.: C/0535/19  

Procedures/Methods:  
The specimens were prepared and analyzed according to internal procedure IT 021.  

Reference Standards:  
ASTM E751  

Reception Date:  
Conclusion Date:  
Technical Responsibility:  

Date: 01/01/1900  
Conclusion Date: 15/02/2024  
Technical Personnel:  
- Leonardo Martins T. (Laboratory Technician)  
- Johnny A. Pereira (Responsible Technician, CREA SP 5063009411)  

bem como estrutura está perfeito, agora eu só preciso adpar, pois a maior parte dos dados já foram recebidos durante o cadrasto,  um otimo exemplo seria o nome do cliente, que podemos encontrar no banco do proprio relatório, pra ser mais especifco usando o SQL, SELECT COD FROM      
analise_falhas WHERE id = $ordem_servico ORDER BY version DESC LIMIT 1"
pra ser mais especifico os campos onde já tem informação, e vai ter que ser colocao automatico ainda sendo eles :  [Insert Client Name] ,  [Insert Client Name], onde está o >[Minimum], e o [Maximum], assim como os outros espaçõs que foram deixados em branco na frente 
os Procedures/Methods - tem uma lista de varoeles certinhos, que podem fazer parte dela 
para esse o mesmo vale : Reference Standards
[Insert Reception Date] esse é o unico que vai estar no banco de dados diferente
 [Insert Conclusion Date]  esse é pra colocar o dia atual 
 [Insert Technical Personnel] nesse caso é pra colocar o usuario do momento 

--- -->

