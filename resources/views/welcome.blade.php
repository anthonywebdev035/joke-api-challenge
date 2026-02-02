<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    @extends("layout.header")

    <div class="container mt-5 pt-5">
        <ol id="jokes-list">
            
        </ol>
        <button class="btn btn-success" id="btn-refresh">Refresh</button>
    </div>


    @yield('content')

    @extends("layout.footer")
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
        jQuery(document).ready(function($){

            ajaxCall();

            $('#btn-refresh').on('click', function(e){

                ajaxCall();

            });

            function ajaxCall(){

                $.ajax({
                    type: "GET",
                    url: "/api/jokes",
                    success: function(response){

                        const results = JSON.parse(response);

                        let jokes_list = '';

                        results.forEach(element => {
                            jokes_list += `<li> Setup: ${element.setup} <br> Punchline: ${element.punchline}</li>`;
                        });

                        $('#jokes-list').empty().html(jokes_list);

                    }
                })

            }

        });
    </script>
</body>
</html>