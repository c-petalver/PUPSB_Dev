<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap Demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-dark text-white text-center">
            <h5 class="mb-0">Campus List</h5>
          </div>
          <div class="card-body">
            <table class="table table-bordered table-hover text-center">
              <thead class="table-dark">
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Title</th>
                  <th scope="col">Content</th>
                  <th scope="col">Date Posted</th>
                  <th scope="col">Expiry Date </th>
                  <th scope="col">Priority </th>
                  <th scope="col">Last Updated</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($bulletin_posts as $bulletin_posts)
                <tr>
                  <th scope="row">{{$bulletin_posts->post_id}}</th>
                  <td>{{$bulletin_posts->title}}</td>
                  <td>{{$bulletin_posts->content}}</td>
                  <td>{{$bulletin_posts->post_date}}<td>
                  <td>{{$bulletin_posts->expiry_date}}<td>
                  <td>{{$bulletin_posts->priority}}<td>
                  <td>{{$bulletin_posts->last_updated}}<td>
                </tr>            
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
