# How to install

* Clone the repo. 
* `cd` into the cloned repo directory. 
* Run `make install`. It should spin up the docker containers and also run migrations.
* Go to http://localhost:8304 to see the app.

## Routes

First you go to the home page. Input url and lifetime in minutes. Then you will be redirected to the stats page.
On the stats page you can use the shortened link by pressing the **Copy** button or follow the link itself by clicking on it.
Also, you can see the total amount of redirects and recent redirects list.
If you use `/{short_code}` url directly in the browser, you will be redirected to the original url.

* GET `/` - Home page.

![Home page](./assets/home.jpg)

* POST `/shorten` - Post endpoint for shortening urls.

* GET `/{shore_code}/stats` - Stats page.

![Stats page](./assets/stats.jpg)

* GET `/{short_code}` - Redirects to the original url.

![Redirects to the original url](./assets/redirect.jpg)

* If you use GET `/{short_code}` on an expired link, you will encounter an error page.

![Redirects to the home page](./assets/expired.jpg)
