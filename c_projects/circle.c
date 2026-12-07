#include <stdio.h>

float calc_area(float radius)
{
    float pi = 3.14;
    float area = pi * radius * radius;
    return area;
}

int main()
{
    float radius, area;

    printf("Enter the radius of the circle: ");
    scanf("%f", &radius);

    area = calc_area(radius);

    printf("The area of the circle is: %.2f m^2\n", area);

    return 0;
}