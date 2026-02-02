<!DOCTYPE html>
<html>
<head>
    <title>Test DOI AJAX</title>
</head>
<body>
    <h1>Testing DOI AJAX</h1>
    
    <div id="results"></div>
    
    <script>
        // Test the AJAX DOI functionality
        async function testDOI() {
            const resultsDiv = document.getElementById('results');
            resultsDiv.innerHTML = '<h2>Testing DOI...</h2>';
            
            try {
                // Test thesis ID 6
                const response = await fetch('ajax_thesis_doi.php?thesis_id=6');
                const data = await response.json();
                
                resultsDiv.innerHTML += '<h3>Response for thesis ID 6:</h3>';
                resultsDiv.innerHTML += '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                
                if (data.success && data.doi) {
                    resultsDiv.innerHTML += '<h3>Generated DOI:</h3>';
                    resultsDiv.innerHTML += '<p>DOI: ' + data.doi + '</p>';
                    resultsDiv.innerHTML += '<p>DOI URL: <a href="https://doi.org/' + data.doi + '" target="_blank">https://doi.org/' + data.doi + '</a></p>';
                }
                
            } catch (error) {
                resultsDiv.innerHTML += '<h3>Error:</h3>';
                resultsDiv.innerHTML += '<p>' + error.message + '</p>';
            }
        }
        
        // Test the thesis data AJAX
        async function testThesisData() {
            const resultsDiv = document.getElementById('results');
            resultsDiv.innerHTML += '<hr><h2>Testing Thesis Data (SDG 2)...</h2>';
            
            try {
                const response = await fetch('ajax_thesis_data.php?sdg_id=2');
                const data = await response.json();
                
                resultsDiv.innerHTML += '<h3>Response for SDG 2:</h3>';
                resultsDiv.innerHTML += '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                
                if (data.success && data.theses && data.theses.length > 0) {
                    resultsDiv.innerHTML += '<h3>First Thesis:</h3>';
                    const thesis = data.theses[0];
                    resultsDiv.innerHTML += '<p>ID: ' + thesis.id + '</p>';
                    resultsDiv.innerHTML += '<p>Title: ' + thesis.title + '</p>';
                    resultsDiv.innerHTML += '<p>Status: ' + thesis.status + '</p>';
                    resultsDiv.innerHTML += '<p>Similarity: ' + thesis.similarity + '%</p>';
                }
                
            } catch (error) {
                resultsDiv.innerHTML += '<h3>Error:</h3>';
                resultsDiv.innerHTML += '<p>' + error.message + '</p>';
            }
        }
        
        // Run tests
        testDOI().then(() => testThesisData());
    </script>
</body>
</html>
