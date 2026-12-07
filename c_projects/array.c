#include <stdio.h>

int main()
{
        int size;
        printf("Enter the size of the array: ");
        scanf("%d", &size);
        int numbers[size];
        int sum = 0;
        float average;
        int i, lowest;
        lowest = numbers[0];
        for (int i = 0; i < size; i++)
        {
                printf("Enter number %d: ", i + 1);
                scanf("%d", &numbers[i]);
                if (numbers[i] < lowest)
                {
                        lowest = numbers[i];
                }
        }

        printf("The numbers in the array are: ");
        for (int i = 0; i < size; i++)
        {
                sum += numbers[i];
        }
        average = (float)sum / size;

        printf("The average of the numbers in the array is: %.2f\n", average);
        for (int i = 0; i < size; i++)

        {
                lowest = numbers[0];
        }
        printf("The lowest number in the array is: %d\n", lowest);

        return 0;

}