<div class="card m-3">
  <div class="card-body">        
      <h3>{{ $question }}</h3>
      @if ($data)
          <pre>{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
      @endif
  </div>
</div>
          