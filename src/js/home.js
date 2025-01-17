// all js for the home page
import ready from 'domready';
import $ from 'jquery';
import 'slick-carousel';
import gsap from 'gsap';

export default class Home {
    constructor() {
        this.init();
    }

    init() {
        this.demoFunction();
    }

    demoFunction() {
        console.log('this is only available for the home page .. check enqueue-scripts.php how they are added');
        
    }
}

ready(() => {
    new Home();
});