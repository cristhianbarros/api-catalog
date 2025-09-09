<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>CatalogAPI API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8080";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.3.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.3.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-products">
                                <a href="#endpoints-GETapi-products">GET api/products</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-cart-items">
                                <a href="#endpoints-POSTapi-cart-items">POST api/cart/items</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-cart-items--product_id-">
                                <a href="#endpoints-DELETEapi-cart-items--product_id-">DELETE api/cart/items/{product_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-checkout">
                                <a href="#endpoints-POSTapi-checkout">POST api/checkout</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-docs">
                                <a href="#endpoints-GETapi-docs">Muestra la documentación de la API en formato HTML.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-docs-json">
                                <a href="#endpoints-GETapi-docs-json">Muestra la documentación de la API en formato JSON (para desarrolladores).</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: September 9, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8080</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-products">GET api/products</h2>

<p>
</p>



<span id="example-requests-GETapi-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8080/api/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-products">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;sku&quot;: &quot;SKU-82559&quot;,
            &quot;name&quot;: &quot;eos vel voluptatem&quot;,
            &quot;price_cents&quot;: 21273,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 96
        },
        {
            &quot;id&quot;: 2,
            &quot;sku&quot;: &quot;SKU-46608&quot;,
            &quot;name&quot;: &quot;sunt accusamus deserunt&quot;,
            &quot;price_cents&quot;: 2485,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 24
        },
        {
            &quot;id&quot;: 3,
            &quot;sku&quot;: &quot;SKU-78054&quot;,
            &quot;name&quot;: &quot;omnis nobis voluptas&quot;,
            &quot;price_cents&quot;: 518,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 260
        },
        {
            &quot;id&quot;: 4,
            &quot;sku&quot;: &quot;SKU-04494&quot;,
            &quot;name&quot;: &quot;tenetur ipsa eius&quot;,
            &quot;price_cents&quot;: 9056,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 88
        },
        {
            &quot;id&quot;: 5,
            &quot;sku&quot;: &quot;SKU-87521&quot;,
            &quot;name&quot;: &quot;laboriosam ex occaecati&quot;,
            &quot;price_cents&quot;: 16444,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 112
        },
        {
            &quot;id&quot;: 6,
            &quot;sku&quot;: &quot;SKU-95948&quot;,
            &quot;name&quot;: &quot;quis dolor voluptas&quot;,
            &quot;price_cents&quot;: 18057,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 426
        },
        {
            &quot;id&quot;: 7,
            &quot;sku&quot;: &quot;SKU-05507&quot;,
            &quot;name&quot;: &quot;sit rerum incidunt&quot;,
            &quot;price_cents&quot;: 8691,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 310
        },
        {
            &quot;id&quot;: 8,
            &quot;sku&quot;: &quot;SKU-81153&quot;,
            &quot;name&quot;: &quot;aliquid soluta quidem&quot;,
            &quot;price_cents&quot;: 4175,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 11
        },
        {
            &quot;id&quot;: 9,
            &quot;sku&quot;: &quot;SKU-50340&quot;,
            &quot;name&quot;: &quot;ipsum eos magnam&quot;,
            &quot;price_cents&quot;: 2672,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 222
        },
        {
            &quot;id&quot;: 10,
            &quot;sku&quot;: &quot;SKU-60204&quot;,
            &quot;name&quot;: &quot;asperiores id consectetur&quot;,
            &quot;price_cents&quot;: 11984,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 195
        },
        {
            &quot;id&quot;: 11,
            &quot;sku&quot;: &quot;SKU-93888&quot;,
            &quot;name&quot;: &quot;enim deleniti ut&quot;,
            &quot;price_cents&quot;: 9401,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 35
        },
        {
            &quot;id&quot;: 12,
            &quot;sku&quot;: &quot;SKU-13072&quot;,
            &quot;name&quot;: &quot;quia ipsa explicabo&quot;,
            &quot;price_cents&quot;: 2073,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 353
        },
        {
            &quot;id&quot;: 13,
            &quot;sku&quot;: &quot;SKU-98887&quot;,
            &quot;name&quot;: &quot;rerum incidunt saepe&quot;,
            &quot;price_cents&quot;: 2718,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 63
        },
        {
            &quot;id&quot;: 14,
            &quot;sku&quot;: &quot;SKU-02199&quot;,
            &quot;name&quot;: &quot;quis a et&quot;,
            &quot;price_cents&quot;: 4744,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 59
        },
        {
            &quot;id&quot;: 15,
            &quot;sku&quot;: &quot;SKU-31468&quot;,
            &quot;name&quot;: &quot;reprehenderit sed dolores&quot;,
            &quot;price_cents&quot;: 7756,
            &quot;currency&quot;: &quot;USD&quot;,
            &quot;stock&quot;: 204
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: null,
        &quot;last&quot;: null,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;http://localhost:8080/api/products?cursor=eyJpZCI6MTUsIl9wb2ludHNUb05leHRJdGVtcyI6dHJ1ZX0&quot;
    },
    &quot;meta&quot;: {
        &quot;path&quot;: &quot;http://localhost:8080/api/products&quot;,
        &quot;per_page&quot;: 15,
        &quot;next_cursor&quot;: &quot;eyJpZCI6MTUsIl9wb2ludHNUb05leHRJdGVtcyI6dHJ1ZX0&quot;,
        &quot;prev_cursor&quot;: null
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-products" data-method="GET"
      data-path="api/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-products"
                    onclick="tryItOut('GETapi-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-products"
                    onclick="cancelTryOut('GETapi-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-cart-items">POST api/cart/items</h2>

<p>
</p>



<span id="example-requests-POSTapi-cart-items">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8080/api/cart/items" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"product_id\": \"architecto\",
    \"qty\": 22
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/cart/items"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "product_id": "architecto",
    "qty": 22
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-cart-items">
</span>
<span id="execution-results-POSTapi-cart-items" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-cart-items"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-cart-items"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-cart-items" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-cart-items">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-cart-items" data-method="POST"
      data-path="api/cart/items"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-cart-items', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-cart-items"
                    onclick="tryItOut('POSTapi-cart-items');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-cart-items"
                    onclick="cancelTryOut('POSTapi-cart-items');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-cart-items"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/cart/items</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-cart-items"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-cart-items"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="product_id"                data-endpoint="POSTapi-cart-items"
               value="architecto"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the products table. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>qty</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="qty"                data-endpoint="POSTapi-cart-items"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 1. Example: <code>22</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-cart-items--product_id-">DELETE api/cart/items/{product_id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-cart-items--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8080/api/cart/items/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/cart/items/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-cart-items--product_id-">
</span>
<span id="execution-results-DELETEapi-cart-items--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-cart-items--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-cart-items--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-cart-items--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-cart-items--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-cart-items--product_id-" data-method="DELETE"
      data-path="api/cart/items/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-cart-items--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-cart-items--product_id-"
                    onclick="tryItOut('DELETEapi-cart-items--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-cart-items--product_id-"
                    onclick="cancelTryOut('DELETEapi-cart-items--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-cart-items--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/cart/items/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-cart-items--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-cart-items--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="DELETEapi-cart-items--product_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-checkout">POST api/checkout</h2>

<p>
</p>



<span id="example-requests-POSTapi-checkout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8080/api/checkout" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/checkout"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-checkout">
</span>
<span id="execution-results-POSTapi-checkout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-checkout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-checkout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-checkout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-checkout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-checkout" data-method="POST"
      data-path="api/checkout"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-checkout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-checkout"
                    onclick="tryItOut('POSTapi-checkout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-checkout"
                    onclick="cancelTryOut('POSTapi-checkout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-checkout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/checkout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-checkout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-checkout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-docs">Muestra la documentación de la API en formato HTML.</h2>

<p>
</p>



<span id="example-requests-GETapi-docs">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8080/api/docs" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/docs"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-docs">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">content-type: text/html; charset=UTF-8
cache-control: no-cache, private
access-control-allow-origin: *
set-cookie: XSRF-TOKEN=eyJpdiI6InZjUFJsN2ptM1RscVcrd0VkamdvUlE9PSIsInZhbHVlIjoibWFhL3VOclBCOFhSU096VFQ1Q2dUbWlDNmMweWFIWHUzSkVOZGMzdHRYMlgrWUw1S2wwSGJrSHJ6bHpmS0xmeG1IcXUyakxid1VTeFBUQ3NFdWxHczZrVHdwUUJPUExpa3kvcFlRd2taUzkwUXNlcVpyWjVzZVU2cnMzYzVtV2EiLCJtYWMiOiI2ZTZkNzNiODE4MjFmYjBjMzViMDgzOTVmMWYwMTE0NWM5ODU3NmExN2JkODcwMmQwOTgzMWI5NjYxMTI4MzIxIiwidGFnIjoiIn0%3D; expires=Tue, 09 Sep 2025 23:19:02 GMT; Max-Age=7200; path=/; samesite=lax; catalogapi-session=eyJpdiI6IlpPd1FHdVh3anFWSE9PNjdTMzlOV3c9PSIsInZhbHVlIjoiQU1nVU1vZjVXUjRWcmV3eWhBZUd2SWMvamNHMGhkelVpZk9TT1hPSXRmSXFLMnY0ZWlESXIxdWdoRDZ1WGxiSWRsZVpiS3VJbjArS1R5NVYxMGhyUEdKQTJ6UldUa1JpV0tGdWRwT0hoeWFZVlNHakdVWDR6RmdkNlVGcmZiemoiLCJtYWMiOiI0NmRiMTVhZGY2NzcyNTJlMWIxMTcwMWExMWNjZGU0MTkzYjM5ZDJlNzNhNTQ2MjJmMWU2MzkwYTE5NTY1NDM0IiwidGFnIjoiIn0%3D; expires=Tue, 09 Sep 2025 23:19:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">&lt;!DOCTYPE html&gt;
&lt;html lang=&quot;es&quot;&gt;
&lt;head&gt;
    &lt;meta charset=&quot;UTF-8&quot;&gt;
    &lt;meta name=&quot;viewport&quot; content=&quot;width=device-width, initial-scale=1.0&quot;&gt;
    &lt;meta http-equiv=&quot;X-UA-Compatible&quot; content=&quot;ie=edge&quot;&gt;
    &lt;title&gt;Bienvenido a Proyecto API Cat&aacute;logo&lt;/title&gt;

    &lt;!-- Estilos CSS (por ejemplo, Bootstrap) --&gt;
    &lt;link href=&quot;https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css&quot; rel=&quot;stylesheet&quot;&gt;

    &lt;!-- FontAwesome para iconos --&gt;
    &lt;link rel=&quot;stylesheet&quot; href=&quot;https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css&quot;&gt;

    &lt;!-- Favicon (si tienes) --&gt;
    &lt;link rel=&quot;icon&quot; href=&quot;http://localhost:8080/images/favicon.ico&quot; type=&quot;image/x-icon&quot;&gt;
    
    &lt;!-- Estilos personalizados --&gt;
    &lt;link href=&quot;http://localhost:8080/css/app.css&quot; rel=&quot;stylesheet&quot;&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;!-- Cabecera (Header) --&gt;
    &lt;header class=&quot;bg-primary text-white py-3&quot;&gt;
        &lt;div class=&quot;container d-flex justify-content-between align-items-center&quot;&gt;
            &lt;h1&gt;&lt;a href
            =&quot;http://localhost:8080&quot; class=&quot;text-white text-decoration-none&quot;&gt;Proyecto API Cat&aacute;logo&lt;/a&gt;&lt;/h1&gt;
            &lt;nav&gt;
                &lt;ul class=&quot;nav&quot;&gt;
                    &lt;li class=&quot;nav-item&quot;&gt;&lt;a href=&quot;http://localhost:8080/api/products&quot; class=&quot;nav-link text-white&quot;&gt;Productos&lt;/a&gt;&lt;/li&gt;
                        &lt;li class=&quot;nav-item&quot;&gt;&lt;a href=&quot;/docs&quot; target=&quot;_blank&quot; class=&quot;nav-link text-white&quot;&gt;Documentaci&oacute;n API&lt;/a&gt;&lt;/li&gt;
                &lt;/ul&gt;
            &lt;/nav&gt;
        &lt;/div&gt;
    &lt;/header&gt;

    &lt;!-- Cuerpo de la p&aacute;gina (Content) --&gt;
    &lt;main class=&quot;py-5 hv-100&quot;&gt;
            &lt;div class=&quot;container&quot;&gt;
        &lt;h1&gt;Documentaci&oacute;n de la API&lt;/h1&gt;
        &lt;p&gt;Bienvenido a la documentaci&oacute;n de la API. A continuaci&oacute;n, ver&aacute;s los endpoints disponibles, as&iacute; como los m&eacute;todos HTTP que se usan, los par&aacute;metros requeridos y las respuestas que se generan.&lt;/p&gt;

        &lt;h2&gt;Version: 1.0&lt;/h2&gt;
        &lt;p&gt;Descripci&oacute;n: API para listar productos, a&ntilde;adirlos al carrito de compras y realizar el checkout de la orden.&lt;/p&gt;

        &lt;h3&gt;EndPoints&lt;/h3&gt;
        &lt;table class=&quot;table&quot;&gt;
            &lt;thead&gt;
                &lt;tr&gt;
                    &lt;th&gt;M&eacute;todo&lt;/th&gt;
                    &lt;th&gt;URL&lt;/th&gt;
                    &lt;th&gt;Descripci&oacute;n&lt;/th&gt;
                    &lt;th&gt;Respuesta&lt;/th&gt;
                &lt;/tr&gt;
            &lt;/thead&gt;
            &lt;tbody&gt;
                &lt;tr&gt;
                    &lt;td&gt;GET&lt;/td&gt;
                    &lt;td&gt;/api/products&lt;/td&gt;
                    &lt;td&gt;Lista todos los productos&lt;/td&gt;
                    &lt;td&gt;200 OK - Un array de productos (JSON)&lt;/td&gt;
                &lt;/tr&gt;
                &lt;tr&gt;
                    &lt;td&gt;POST&lt;/td&gt;
                    &lt;td&gt;/api/cart/items&lt;/td&gt;
                    &lt;td&gt;Crea un nuevo carrito de compras con el producto seleccionado&lt;/td&gt;
                    &lt;td&gt;201 Created - Detalles del carrito creado&lt;/td&gt;
                &lt;/tr&gt;
                &lt;tr&gt;
                    &lt;td&gt;DELETE&lt;/td&gt;
                    &lt;td&gt;/api/cart/items/:product&lt;/td&gt;
                    &lt;td&gt;Elimina un producto del carrito de compras&lt;/td&gt;
                    &lt;td&gt;204 Sin Contenido&lt;/td&gt;
                &lt;/tr&gt;
                &lt;tr&gt;
                    &lt;td&gt;POST&lt;/td&gt;
                    &lt;td&gt;/api/checkout&lt;/td&gt;
                    &lt;td&gt;Realiza el checkout del carrito&lt;/td&gt;
                    &lt;td&gt;200 OK - Confirmaci&oacute;n de orden creada y envi&oacute; de correo&lt;/td&gt;
                &lt;/tr&gt;
            &lt;/tbody&gt;
        &lt;/table&gt;
    &lt;/div&gt;
    &lt;/main&gt;

    &lt;!-- Pie de p&aacute;gina (Footer) --&gt;
    &lt;footer class=&quot;bg-dark text-white py-3&quot;&gt;
        &lt;div class=&quot;container text-center&quot;&gt;
            &lt;p&gt;&amp;copy; 2025 Proyecto API Cat&aacute;logo. Todos los derechos reservados.&lt;/p&gt;
        &lt;/div&gt;
    &lt;/footer&gt;

    &lt;!-- Scripts JS (por ejemplo, Bootstrap JS) --&gt;
    &lt;script src=&quot;https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js&quot;&gt;&lt;/script&gt;
    
    &lt;!-- Scripts personalizados --&gt;
    &lt;script src=&quot;http://localhost:8080/js/app.js&quot;&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;
</code>
 </pre>
    </span>
<span id="execution-results-GETapi-docs" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-docs"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-docs"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-docs" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-docs">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-docs" data-method="GET"
      data-path="api/docs"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-docs', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-docs"
                    onclick="tryItOut('GETapi-docs');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-docs"
                    onclick="cancelTryOut('GETapi-docs');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-docs"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/docs</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-docs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-docs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-docs-json">Muestra la documentación de la API en formato JSON (para desarrolladores).</h2>

<p>
</p>



<span id="example-requests-GETapi-docs-json">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8080/api/docs/json" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8080/api/docs/json"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-docs-json">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
set-cookie: XSRF-TOKEN=eyJpdiI6IjZCSjJOL0FxazJ0NExoUGtuaFozNVE9PSIsInZhbHVlIjoiTTFhVU9yL2kyQkdPSENMU09DQWw5dTlQdmF4d1NNRmNBejVkZFJyeXBod0pCWlZSbUhvL3Ezem9SeHRGZGRzaWcrMjh2MGRxcWE0ZFZkdFcyUHpoY1RwVkFRajYvNnZWZ2xHdVhUcE9FS2VoRTkvNDk2eTZlSDZ1SEdxeFNFb3ciLCJtYWMiOiJmN2MwYzY3NmNhNWJhNGZhNDMyNWIwYTQ0YjhlMzBjYTI2MjU0YWM0MmViNDE3OTM1YmU4MTMxY2ExNThhMmFjIiwidGFnIjoiIn0%3D; expires=Tue, 09 Sep 2025 23:19:02 GMT; Max-Age=7200; path=/; samesite=lax; catalogapi-session=eyJpdiI6IlpIcSsyVm56d1Y1WFpOWlRJQ1VxdEE9PSIsInZhbHVlIjoiQWY4azRiNmw2bGg0R3VkQlVSRCtJcW9qR2FaM1lKcDhKMCtxWlBXek8xVGg0ODY4a0U3UlpWbG8rSW9PSWNiUm1Tbkw4c1JkY2ZMdWNiVGJwNlpDL2FKR1dwRVhFRDlNL0NScEV1YjNPRlRlSmRiNVhFLytITy8rKzVxUXRSWWkiLCJtYWMiOiIxZTAwOTcyYmRlNGY0ODU4NDE1NTBmMzUzZGMyZmQ4NGVhYzU5ZjJlN2E2MzA4ZDk5N2MzYTUzZGNhNGU0OGVkIiwidGFnIjoiIn0%3D; expires=Tue, 09 Sep 2025 23:19:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;version&quot;: &quot;1.0&quot;,
    &quot;description&quot;: &quot;API de ejemplo para gestionar productos, carritos y pagos.&quot;,
    &quot;endpoints&quot;: [
        {
            &quot;method&quot;: &quot;GET&quot;,
            &quot;url&quot;: &quot;/api/products&quot;,
            &quot;description&quot;: &quot;Lista todos los productos.&quot;,
            &quot;parameters&quot;: [],
            &quot;response&quot;: {
                &quot;status&quot;: &quot;200 OK&quot;,
                &quot;body&quot;: &quot;Un array de productos con los campos id, nombre, precio, stock, etc.&quot;
            }
        },
        {
            &quot;method&quot;: &quot;GET&quot;,
            &quot;url&quot;: &quot;/api/products/{id}&quot;,
            &quot;description&quot;: &quot;Obtiene un producto espec&iacute;fico por ID.&quot;,
            &quot;parameters&quot;: {
                &quot;{id}&quot;: &quot;ID del producto.&quot;
            },
            &quot;response&quot;: {
                &quot;status&quot;: &quot;200 OK&quot;,
                &quot;body&quot;: &quot;Un objeto producto con los detalles completos.&quot;
            }
        },
        {
            &quot;method&quot;: &quot;POST&quot;,
            &quot;url&quot;: &quot;/api/cart&quot;,
            &quot;description&quot;: &quot;Crea un nuevo carrito de compras.&quot;,
            &quot;parameters&quot;: {
                &quot;user_id&quot;: &quot;ID del usuario para asociar el carrito.&quot;
            },
            &quot;response&quot;: {
                &quot;status&quot;: &quot;201 Created&quot;,
                &quot;body&quot;: &quot;Detalles del carrito reci&eacute;n creado.&quot;
            }
        },
        {
            &quot;method&quot;: &quot;POST&quot;,
            &quot;url&quot;: &quot;/api/checkout&quot;,
            &quot;description&quot;: &quot;Realiza el checkout del carrito.&quot;,
            &quot;parameters&quot;: {
                &quot;cart_id&quot;: &quot;ID del carrito para realizar el pago.&quot;
            },
            &quot;response&quot;: {
                &quot;status&quot;: &quot;200 OK&quot;,
                &quot;body&quot;: &quot;Confirmaci&oacute;n de pago y detalles de la orden.&quot;
            }
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-docs-json" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-docs-json"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-docs-json"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-docs-json" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-docs-json">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-docs-json" data-method="GET"
      data-path="api/docs/json"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-docs-json', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-docs-json"
                    onclick="tryItOut('GETapi-docs-json');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-docs-json"
                    onclick="cancelTryOut('GETapi-docs-json');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-docs-json"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/docs/json</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-docs-json"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-docs-json"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
