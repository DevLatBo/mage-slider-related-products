# Módulo Magento2 RELATED PRODUCTS - SLIDER

This project was developed by **Oscar Rolando Gamboa Acho** with the goal of supporting 
other developers in building their projects and making it easier to develop new modules and/or complete systems.

If you have any questions, feedback, or find any bugs, please report them in Issues so we can improve the module hosted in this repository. :nerd_face:

---

## CONTENT
* [About Magento](#about-magento)
* [About KnockoutJS](#about-knockoutjs)
* [Project](#project)
  * [Versions](#versions)
  * [Setup](#setup)
  * [Behavior](#behavior)
* [Questions](#questions)
---

## About Magento
Magento is an open source e-commerce platform that can be used to manage all kinds of online stores. 
There is also an Enterprise edition, but that one comes at a cost and includes more features.

Magento lets you build a fully customized online store. 
It's an open source tool that ships with a specific set of functionalities.

It was originally created in 2007 and released to the market as an e-commerce solution.
Today it offers more features and several editions tailored to the needs or sales volume of each online store.

You can download it from the official website: [Adobe Commerce](https://business.adobe.com/la/products/magento/open-source.html).

---

## About KnockoutJS
A JavaScript implementation that follows the MVVM (Model-View-ViewModel) pattern. 
It makes it easy to bind DOM elements to model data using a readable, concise syntax, 
so that changing the state of the data model automatically updates the user interface.

---

## Project
This project is a module for the Magento 2 framework that customizes the Related Products section on the PDP (Product Detail Page), replacing the static grid with an infinite auto-scrolling carousel and adding a placeholder image for products that don't have their own image uploaded.

The entire customization is configurable from the admin panel (Stores > Configuration > DEVLAT > Related Products) and is applied only when the section is enabled. If it's disabled, the PDP falls back to Magento's native behavior without affecting features such as add to cart or add to wishlist.

---

### Versions
* Magento 2.4.4 (Open Source).
* Composer: 1.9.3.
* PHP 8.1.
* Librería de KnockoutJS 3.4.2
---

### Setup
Installing the project is very simple: you just need to clone this project inside `app/code` in the framework. Create the `Devlat` directory (inside the same `app/code`), and then clone the repository into it.

Then, to install the project within the framework, follow these steps:

* ```bin/magento module:status``` (verify that your module appears among the ones that are not installed — by default it is inactive or disabled).
* Run the following command to enable the module: ```bin/magento module:enable Devlat_RelatedProducts```.
* Run ```bin/magento setup:upgrade``` to proceed with the module installation.

---

### Behavior

This module's behavior doesn't alter any existing functionality, such as adding a product to 
the wishlist or adding it to the cart. The customization focuses on making the related products 
section more interactive by replacing the static grid with an infinite auto-scrolling 
carousel and adding a placeholder image for products that don't have their own image uploaded.

Both the carousel and the placeholder image will only work if enabled in their configuration, 
which can be found at Admin > Stores > Settings > Configuration > DEVLAT > Related Products. 
If the section is disabled, the PDP falls back to Magento's native behavior.

From that same configuration you can control the carousel's behavior:

* **Items to Show**: number of products visible at a time (each card's width is calculated based on this value, with its own limit on tablet and mobile so the cards don't end up too narrow).
* **Speed**: speed of the automatic scrolling.
* **Pause on Hover**: pauses the auto-scroll while the user hovers over the carousel.
* **Step Count**: number of products the carousel advances with each click on the arrows.

In the Placeholder section you can choose between using 
the module's default image (the Devlat logo, which is installed automatically in `pub/media/related_products/placeholder`), 
uploading your own image (jpg, jpeg, gif, png), or removing it so that Magento uses 
its native placeholder.

The carousel is implemented with custom JavaScript on top of `requestAnimationFrame`, 
cloning the list items to simulate the infinite loop, 
so it doesn't require any third-party external libraries.

---

## Questions
If you have any questions or need help with the module, 
feel free to reach out to me on my social media and 
I'll get back to you as soon as possible :sunglasses::

  <a href="https://www.linkedin.com/in/oscarrolandogamboa/">
      <img align="left" alt="Oscar Rolando Gamboa Acho | Linkedin" width="30px" src="https://raw.githubusercontent.com/CLorant/readme-social-icons/main/large/filled/linkedin.svg" />
  </a>
  <a href="https://x.com/DevLatBo">
    <img align="left" alt="Oscar Rolando Gamboa Acho | X-Twitter" width="32px" src="https://raw.githubusercontent.com/CLorant/readme-social-icons/main/large/filled/twitter-x.svg" />
  </a> &nbsp;&nbsp;
  <a href="https://youtube.com/DevLatBo">
    <img align="left" alt="Oscar Rolando Gamboa Acho | Youtube" width="30px" src="https://raw.githubusercontent.com/CLorant/readme-social-icons/main/large/filled/youtube.svg" />
  </a> &nbsp;&nbsp;
