'use strict'; // report common coding mistakes as errors

const rules = { // one rule per field: a regular expression and its message
  name:  { regex: /^[\p{L} .'-]{3,60}$/u, message: 'Enter 3-60 letters (spaces allowed).' }, // letters of any language
  email: { regex: /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/, message: 'Enter an email like you@example.com.' }, // text @ text . letters
  phone: { regex: /^01[0125]\d{8}$/, message: 'Enter 11 digits starting 010, 011, 012 or 015.' }, // Egyptian mobile
  msg:   { regex: /^[^<>]{0,500}$/, message: 'Up to 500 characters, without < or >.' } // optional, no HTML tags
}; // end of rules

function isValid(value, regex) { // declaration with two parameters
  return regex.test(value.trim()); // return value: true if the trimmed text matches
} // end of isValid

function validateField(id) { // checks one field and shows its message
  const input = document.getElementById(id); // find the input
  const ok = isValid(input.value, rules[id].regex); // invoke isValid
  document.getElementById(id + '-error').textContent = ok ? '' : rules[id].message; // show or clear the error
  input.classList.toggle('invalid', !ok); // red border only when wrong
  return ok; // tell the caller the result
} // end of validateField

async function loadData() { // AJAX: read the JSON file without reloading the page
  const response = await fetch('data.json'); // request the file and wait
  if (!response.ok) { throw new Error('Could not load data.json'); } // stop on a failed request
  return response.json(); // parse the JSON text into an object
} // end of loadData

function renderList(list, products) { // draws products inside a list element
  list.textContent = ''; // remove old results
  products.forEach(function (product) { // loop over the products
    const item = document.createElement('li'); // make a list item
    item.textContent = product.name + ' - $' + product.price; // textContent is safe from XSS
    list.appendChild(item); // add it to the page
  }); // end of loop
} // end of renderList

function setupSearch(data) { // live search on the store page
  const box = document.getElementById('search'); // the search box
  box.addEventListener('input', function () { // run on every key press
    const term = box.value.trim().toLowerCase(); // text to look for
    const found = data.products.filter(function (p) { return p.name.toLowerCase().includes(term); }); // keep matching names
    renderList(document.getElementById('results'), term ? found : []); // show matches, nothing if empty
  }); // end of listener
} // end of setupSearch

function setupForm(data) { // behaviour of the sign-up form
  const form = document.getElementById('signup-form'); // the form
  const select = document.getElementById('plan'); // the plan list
  const wanted = new URLSearchParams(window.location.search).get('plan'); // read ?plan= from the address
  if (['1', '2', '3'].includes(wanted)) { select.value = wanted; } // preselect the chosen plan
  function showPlan() { // describes the selected plan
    const plan = data ? data.plans.find(function (p) { return String(p.id) === select.value; }) : null; // look it up in the JSON
    document.getElementById('plan-info').textContent = plan ? plan.description : ''; // show its description
  } // end of showPlan
  showPlan(); // show it on page load
  select.addEventListener('change', showPlan); // and whenever the choice changes
  Object.keys(rules).forEach(function (id) { // for every validated field
    document.getElementById(id).addEventListener('blur', function () { validateField(id); }); // check when the user leaves it
  }); // end of loop
  form.addEventListener('submit', function (event) { // when Send is pressed
    const results = Object.keys(rules).map(validateField); // check all fields so all errors appear
    if (results.includes(false)) { event.preventDefault(); } // block sending if any field is wrong
  }); // end of submit listener
} // end of setupForm

async function init() { // starting point
  let data = null; // stays null if loading fails
  try { data = await loadData(); } catch (error) { console.error(error); } // report problems in the console
  if (document.getElementById('signup-form')) { setupForm(data); } // contact page only
  if (data && document.getElementById('search')) { setupSearch(data); } // store page only
} // end of init

init(); // invoke the starting function
