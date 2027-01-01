// Search recipes live with XMLHttpRequest; PHP returns prepared-query results as JSON.
(function () {
  var form = document.getElementById('recipeFilter');
  var grid = document.getElementById('recipeGrid');
  var query = document.getElementById('recipeQuery');
  var category = document.getElementById('recipeCategory');
  var empty = document.getElementById('recipeEmpty');
  if (!form || !grid || !query || !category || !window.XMLHttpRequest) return;
  var timer;
  function text(tag, value, className) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    node.textContent = value == null ? '' : String(value);
    return node;
  }
  function draw(rows) {
    grid.replaceChildren();
    rows.forEach(function (r) {
      var card = document.createElement('article'); card.className = 'recipe-card';
      var image = document.createElement('div'); image.className = 'card-image';
      if (/^#[0-9a-f]{6}$/i.test(r.color || '')) image.style.backgroundColor = r.color;
      if (r.image && /^images\/[A-Za-z0-9._-]+$/.test(r.image)) {
        var img = document.createElement('img'); img.src = r.image; img.alt = r.title || 'Recipe'; image.appendChild(img);
      } else image.appendChild(text('span', r.emoji || '🍽️', 'emoji'));
      var favorite = document.createElement('form'); favorite.method = 'post'; favorite.className = 'favorite-form';
      var token = document.createElement('input'); token.type = 'hidden'; token.name = 'csrf_token'; token.value = grid.dataset.csrf; favorite.appendChild(token);
      [['action','recipe-favorite'],['id',r.id]].forEach(function (pair) { var input=document.createElement('input');input.type='hidden';input.name=pair[0];input.value=pair[1];favorite.appendChild(input); });
      var heart = document.createElement('button'); heart.type='submit'; heart.className='heart'; heart.setAttribute('aria-label','Toggle favorite'); heart.textContent=Number(r.favorite)?'♥':'♡'; favorite.appendChild(heart); image.appendChild(favorite);
      card.appendChild(image); card.appendChild(text('h3',r.title));
      var meta=text('p','🕒 '+r.cooking_time+' mins · 🍴 '+r.category+' · ⭐ '+(Number(r.rating)>0?r.rating+'/5':'Not rated'),'recipe-meta'); card.appendChild(meta);
      var link=text('a','View Recipe','view-btn'); link.href='index.php?page=recipe-detail&id='+encodeURIComponent(r.id); card.appendChild(link);
      grid.appendChild(card);
    });
    if (empty) empty.hidden = rows.length > 0;
  }
  function search() {
    var request = new XMLHttpRequest();
    var params = new URLSearchParams({action:'recipe-search',q:query.value,category:category.value,show:new URLSearchParams(window.location.search).get('show') || ''});
    request.open('GET','index.php?'+params.toString(),true);
    request.setRequestHeader('Accept','application/json');
    request.onreadystatechange=function(){ if(request.readyState!==4)return; if(request.status===200){try{draw(JSON.parse(request.responseText).recipes||[]);}catch(e){}} };
    request.send();
  }
  query.addEventListener('input',function(){clearTimeout(timer);timer=setTimeout(search,250);});
  category.addEventListener('change',search);
  form.addEventListener('submit',function(event){event.preventDefault();search();});
})();
