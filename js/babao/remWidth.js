
    ~function () {
        // Gets a high and sets the visual window
        var width = document.getElementsByTagName('html')[0].getBoundingClientRect().width,
                fontSize = document.getElementsByTagName("html")[0];

                console.log(width);
        fontSize.style.fontSize = width * 0.05 + "px";
    }();