(function(){
  var form = document.getElementById('searchForm');
  if(!form) return;
  var toInput = document.getElementById('toInput');
  var durationSelect = document.getElementById('durationSelect');
  var budgetSelect = document.getElementById('budgetSelect');
  var resultsWrap = document.querySelector('.results .grid');
  var countEl = document.querySelector('.results-count');

  function inDuration(days, sel){
    if(!sel) return true;
    if(sel === '3-5') return days >= 3 && days <= 5;
    if(sel === '6-8') return days >= 6 && days <= 8;
    if(sel === '9-12') return days >= 9 && days <= 12;
    return true;
  }
  function inBudget(price, sel){
    if(!sel) return true;
    if(sel === 'lt-30000') return price < 30000;
    if(sel === '30-60') return price >= 30000 && price <= 60000;
    if(sel.indexOf('>') === 0) return price > 60000;
    return true;
  }
  function matchDestination(card, q){
    if(!q) return true;
    q = q.trim().toLowerCase();
    var d = (card.dataset.destination||'').toLowerCase();
    var t = (card.dataset.theme||'').toLowerCase();
    var titleEl = card.querySelector('.card-title');
    var title = titleEl ? titleEl.textContent.toLowerCase() : '';
    return d.includes(q) || t.includes(q) || title.includes(q);
  }

  function filter(){
    if(!resultsWrap) return;
    var cards = resultsWrap.querySelectorAll('.card');
    var q = toInput ? toInput.value : '';
    var dur = durationSelect ? durationSelect.value : '';
    var bud = budgetSelect ? budgetSelect.value : '';
    var shown = 0;
    cards.forEach(function(card){
      var days = parseInt(card.dataset.days||'0',10);
      var price = parseInt(card.dataset.price||'0',10);
      var ok = matchDestination(card, q) && inDuration(days, dur) && inBudget(price, bud);
      card.style.display = ok ? '' : 'none';
      if(ok) shown++;
    });
    if(countEl){
      countEl.textContent = shown + (shown === 1 ? ' package' : ' packages');
    }
  }

  form.addEventListener('submit', function(e){ e.preventDefault(); filter(); });
})();
