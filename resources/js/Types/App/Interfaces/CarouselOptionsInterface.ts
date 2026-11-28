export interface CarouselOptionsInterface {
    itemCount: () => number;
    // How many cards fit on a desktop: the server-rendered page counts with it until the carousel measures the screen.
    desktopVisibleCards: number;
    onForward?: () => void;
}
