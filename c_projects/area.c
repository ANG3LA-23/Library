#include <stdio.h>

int main()
{
     float pi = 3.14;
    float length, width, area1;
    float radius, area2;
    float total_area;

    printf("Enter the length of the rectangle: ");
    scanf("%f", &length);
    printf("Enter the width of the rectangle: ");
    scanf("%f", &width);
    area1 = length * width;

    printf("Enter the radius of the circle: ");
    scanf("%f", &radius);
    area2 = pi * radius * radius;

    total_area = area1 + area2;

    printf("The area of the rectangle is: %.2f m^2\n", area1);
    printf("The area of the circle is: %.2f m^2\n", area2);
    printf("The total area is: %.2f m^2\n", total_area);

    return 0;
}